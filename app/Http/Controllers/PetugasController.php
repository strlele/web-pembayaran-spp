<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Spp;
use App\Models\Siswa;
use App\Models\PrestasiDiskon;
use App\Services\DiskonPembayaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $petugasId = Auth::id();

        // Statistik khusus untuk petugas yang sedang login
        $transaksiHariIni = Pembayaran::where('id_petugas', $petugasId)
            ->whereDate('tgl_bayar', now())
            ->count();

        $transaksiBulanIni = Pembayaran::where('id_petugas', $petugasId)
            ->whereMonth('tgl_bayar', now()->month)
            ->whereYear('tgl_bayar', now()->year)
            ->count();

        $pendapatanHariIni = Pembayaran::where('id_petugas', $petugasId)
            ->whereDate('tgl_bayar', now())
            ->sum('jumlah_bayar');

        $transaksiTerakhir = Pembayaran::where('id_petugas', $petugasId)
            ->with(['siswa.kelas.kompetensi'])
            ->orderByDesc('tgl_bayar')
            ->limit(5)
            ->get();

        return view('petugas.dashboard', [
            'transaksiHariIni' => $transaksiHariIni,
            'transaksiBulanIni' => $transaksiBulanIni,
            'pendapatanHariIni' => $pendapatanHariIni,
            'transaksiTerakhir' => $transaksiTerakhir,
        ]);
    }

    public function pembayaran()
    {
        $sppOptions = Spp::orderByDesc('tahun')->get();
        $siswaOptions = Siswa::with(['kelas'])
            ->orderBy('nama')
            ->get();
        return view('petugas.pembayaran.index', compact('sppOptions','siswaOptions'));
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'nisn' => ['required','string','size:10','exists:siswa,nisn'],
            'tgl_bayar' => ['required','date'],
            'bulan_dibayar' => ['required','array','min:1'],
            'bulan_dibayar.*' => ['string','max:10'],
            'tahun_dibayar' => ['required','string','size:4'],
            'id_spp' => ['required','integer','exists:spp,id_spp'],
            'jumlah_bayar' => ['nullable','integer','min:0'],
        ]);

        $validated['id_petugas'] = Auth::id();

        $nominal = (int) (optional(Spp::find($validated['id_spp']))->nominal ?? 0);
        $diskonService = app(DiskonPembayaranService::class);

        $created = 0; $skipped = [];
        $insertedMonths = [];
        foreach ((array)$validated['bulan_dibayar'] as $bulan) {
            $exists = Pembayaran::where('nisn', $validated['nisn'])
                ->where('bulan_dibayar', $bulan)
                ->where('tahun_dibayar', $validated['tahun_dibayar'])
                ->where('id_spp', $validated['id_spp'])
                ->exists();
            if ($exists) { $skipped[] = $bulan; continue; }

            $diskon = $diskonService->hitung(
                (string) $validated['nisn'],
                (string) $bulan,
                (string) $validated['tahun_dibayar'],
                $nominal
            );

            Pembayaran::create([
                'id_petugas' => $validated['id_petugas'],
                'nisn' => $validated['nisn'],
                'tgl_bayar' => $validated['tgl_bayar'],
                'bulan_dibayar' => $bulan,
                'tahun_dibayar' => $validated['tahun_dibayar'],
                'id_spp' => $validated['id_spp'],
                'diskon_jenis' => $diskon['diskon_jenis'],
                'diskon_persen' => $diskon['diskon_persen'],
                'diskon_nominal' => $diskon['diskon_nominal'],
                'diskon_prestasi_persen' => $diskon['diskon_prestasi_persen'],
                'diskon_prestasi_nominal' => $diskon['diskon_prestasi_nominal'],
                'diskon_sosial_persen' => $diskon['diskon_sosial_persen'],
                'diskon_sosial_nominal' => $diskon['diskon_sosial_nominal'],
                'diskon_total_nominal' => $diskon['diskon_total_nominal'],
                'jumlah_bayar' => $diskon['jumlah_bayar'],
            ]);
            $created++;
            $insertedMonths[] = $bulan;
        }

        $msg = "Transaksi tersimpan: {$created} bulan" . ($skipped ? ", terlewati (sudah ada): ".implode(', ', $skipped) : '');
        if ($request->wantsJson()) {
            return response()->json(['message' => $msg], $created ? 201 : 200);
        }
        // Jika tidak ada bulan yang benar-benar tersimpan baru, kembali ke history seperti biasa
        if ($created === 0 || empty($insertedMonths)) {
            return redirect()->route('petugas.pembayaran.history')->with('success', $msg);
        }

        // Ambil daftar pembayaran yang baru saja dibuat untuk dijadikan satu kwitansi
        $pembayaranList = Pembayaran::with(['siswa.kelas.kompetensi', 'spp', 'petugas'])
            ->where('nisn', $validated['nisn'])
            ->whereDate('tgl_bayar', $validated['tgl_bayar'])
            ->where('tahun_dibayar', $validated['tahun_dibayar'])
            ->where('id_spp', $validated['id_spp'])
            ->whereIn('bulan_dibayar', $insertedMonths)
            ->orderBy('tgl_bayar')
            ->orderBy('bulan_dibayar')
            ->get();

        if ($pembayaranList->isEmpty()) {
            return redirect()->route('petugas.pembayaran.history')->with('success', $msg);
        }

        $fileName = 'kwitansi-spp-' . $validated['nisn'] . '-' . now()->format('YmdHis') . '.pdf';
        $pdf = Pdf::loadView('petugas.pembayaran.kwitansi-pdf', [
            'pembayaranList' => $pembayaranList,
            'message' => $msg,
        ]);

        return $pdf->download($fileName);
    }

    public function previewDiskon(Request $request)
    {
        $validated = $request->validate([
            'nisn' => ['required', 'string', 'size:10', 'exists:siswa,nisn'],
            'bulan' => ['required', 'string', 'max:10'],
            'tahun' => ['required', 'string', 'size:4'],
            'id_spp' => ['required', 'integer', 'exists:spp,id_spp'],
        ]);

        $nominal = (int) (optional(Spp::find($validated['id_spp']))->nominal ?? 0);
        $diskon = app(DiskonPembayaranService::class)->hitung(
            (string) $validated['nisn'],
            (string) $validated['bulan'],
            (string) $validated['tahun'],
            $nominal
        );

        return response()->json($diskon);
    }

    // Lookup data siswa berdasarkan NISN (untuk auto-sugesti)
    public function siswaLookup(string $nisn)
    {
        $siswa = Siswa::with(['kelas.kompetensi','spp'])
            ->where('nisn', $nisn)
            ->first();
        if (!$siswa) {
            return response()->json(['message' => 'Siswa tidak ditemukan'], 404);
        }
        return response()->json([
            'nisn' => $siswa->nisn,
            'nis' => $siswa->nis,
            'nama' => $siswa->nama,
            'kelas' => optional($siswa->kelas)->nama_kelas,
            'kompetensi' => optional(optional($siswa->kelas)->kompetensi)->nama_kompetensi,
            'spp' => $siswa->spp ? [
                'id_spp' => $siswa->spp->id_spp,
                'tahun' => $siswa->spp->tahun,
                'nominal' => $siswa->spp->nominal,
            ] : null,
        ]);
    }

    // Autocomplete siswa untuk petugas
    public function siswaSearch(Request $request)
    {
        $q = trim((string)$request->query('q', ''));
        if ($q === '') {
            return response()->json([]);
        }
        $items = Siswa::with('kelas.kompetensi')
            ->where(function($w) use ($q){
                $w->where('nama', 'like', "%$q%")
                  ->orWhere('nis', 'like', "%$q%")
                  ->orWhere('nisn', 'like', "%$q%");
            })
            ->orderBy('nama')
            ->limit(10)
            ->get()
            ->map(function($s){
                $prestasi = PrestasiDiskon::where('nisn', $s->nisn)
                    ->orderByDesc('tahun')
                    ->orderByRaw("FIELD(bulan,'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember')")
                    ->first();

                $kelasNama = optional($s->kelas)->nama_kelas;
                $kodeKompetensi = optional(optional($s->kelas)->kompetensi)->kode_kompetensi;
                $kelasKode = $kelasNama;
                if ($kelasNama && $kodeKompetensi) {
                    $kelasKode = stripos($kelasNama, $kodeKompetensi) === false
                        ? ($kelasNama . '-' . $kodeKompetensi)
                        : $kelasNama;
                }

                $label = trim($s->nama
                    . ($kelasKode ? (' – ' . $kelasKode) : '')
                    . ' (' . $s->nisn . ')');
                return [
                    'nisn' => $s->nisn,
                    'nis' => $s->nis,
                    'nama' => $s->nama,
                    'id_spp' => $s->id_spp,
                    'status_sosial' => $s->status_sosial ?? 'normal',
                    'peringkat' => $prestasi ? (int) $prestasi->peringkat : null,
                    'kelas' => $kelasNama,
                    'kelas_kode' => $kelasKode,
                    'kode_kompetensi' => $kodeKompetensi,
                    'kompetensi' => optional(optional($s->kelas)->kompetensi)->nama_kompetensi,
                    'label' => $label,
                ];
            });
        return response()->json($items);
    }

    // Daftar bulan yang sudah dibayar untuk kombinasi NISN, tahun, dan SPP (untuk auto-tandai checkbox)
    public function paidMonths(Request $request)
    {
        $validated = $request->validate([
            'nisn' => ['required','string','size:10','exists:siswa,nisn'],
            'tahun' => ['required','string','size:4'],
            'id_spp' => ['required','integer','exists:spp,id_spp'],
        ]);

        $months = Pembayaran::where('nisn', $validated['nisn'])
            ->where('tahun_dibayar', $validated['tahun'])
            ->where('id_spp', $validated['id_spp'])
            ->pluck('bulan_dibayar')
            ->values();
        return response()->json(['months' => $months]);
    }

    // History transaksi dengan filter NISN dan periode (bulan/tahun)
    public function history(Request $request)
    {
        $query = Pembayaran::query()
            ->leftJoin('spp', 'pembayaran.id_spp', '=', 'spp.id_spp')
            ->leftJoin('petugas', 'pembayaran.id_petugas', '=', 'petugas.id_petugas')
            ->leftJoin('siswa', 'pembayaran.nisn', '=', 'siswa.nisn')
            ->leftJoin('kelas', 'siswa.id_kelas', '=', 'kelas.id_kelas')
            ->leftJoin('kompetensi_keahlian', 'kelas.id_kompetensi', '=', 'kompetensi_keahlian.id_kompetensi')
            ->select(
                'pembayaran.*',
                'spp.tahun as spp_tahun',
                'spp.nominal as spp_nominal',
                'petugas.nama_petugas as entri_nama',
                'petugas.level as entri_level',
                'siswa.nama as nama_siswa',
                'kelas.nama_kelas as kelas_nama',
                'kompetensi_keahlian.kode_kompetensi as kode_kompetensi'
            );

        if ($request->filled('nisn')) {
            $query->where('pembayaran.nisn', $request->string('nisn'));
        }
        if ($request->filled('bulan')) {
            $query->where('pembayaran.bulan_dibayar', $request->string('bulan'));
        }
        if ($request->filled('tahun')) {
            $query->where('pembayaran.tahun_dibayar', $request->string('tahun'));
        }
        if ($request->filled('id_spp')) {
            $query->where('pembayaran.id_spp', $request->integer('id_spp'));
        }

        $items = $query->orderByDesc('pembayaran.tgl_bayar')->paginate(5)->appends($request->query());

        $sppOptions = Spp::orderByDesc('tahun')->get();
        $siswaOptions = Siswa::with(['kelas.kompetensi'])->orderBy('nama')->get();
        return view('petugas.pembayaran.history', compact('items','sppOptions','siswaOptions'));
    }

    public function kwitansiPdf(Pembayaran $pembayaran)
    {
        $pembayaran->loadMissing(['siswa.kelas.kompetensi', 'spp', 'petugas']);

        $pembayaranList = collect([$pembayaran]);
        $fileName = 'kwitansi-spp-' . $pembayaran->nisn . '-' . now()->format('YmdHis') . '.pdf';

        $pdf = Pdf::loadView('petugas.pembayaran.kwitansi-pdf', [
            'pembayaranList' => $pembayaranList,
            'message' => 'Cetak ulang kwitansi untuk 1 bulan',
        ]);

        return $pdf->download($fileName);
    }
}
