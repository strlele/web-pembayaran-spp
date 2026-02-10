<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Spp;
use App\Models\PrestasiDiskon;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    private function generatePrestasiMonths(string $mulaiBulan, string $mulaiTahun, int $durasi): array
    {
        $bulanList = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        $idx = array_search($mulaiBulan, $bulanList, true);
        if ($idx === false) {
            return [];
        }
        $tahun = (int) $mulaiTahun;
        $out = [];
        for ($i = 0; $i < $durasi; $i++) {
            $pos = $idx + $i;
            $y = $tahun + intdiv($pos, 12);
            $m = $bulanList[$pos % 12];
            $out[] = ['bulan' => $m, 'tahun' => str_pad((string) $y, 4, '0', STR_PAD_LEFT)];
        }
        return $out;
    }

    private function syncPrestasiDiskon(string $nisn, ?int $peringkat, ?string $mulaiBulan, ?string $mulaiTahun): void
    {
        if (!$peringkat || !$mulaiBulan || !$mulaiTahun) {
            PrestasiDiskon::where('nisn', $nisn)->delete();
            return;
        }

        $durasi = match ($peringkat) {
            1 => 3,
            2 => 2,
            3 => 1,
            default => 0,
        };
        if ($durasi <= 0) {
            PrestasiDiskon::where('nisn', $nisn)->delete();
            return;
        }

        $months = $this->generatePrestasiMonths($mulaiBulan, $mulaiTahun, $durasi);
        PrestasiDiskon::where('nisn', $nisn)->delete();
        foreach ($months as $m) {
            PrestasiDiskon::updateOrCreate(
                ['nisn' => $nisn, 'bulan' => $m['bulan'], 'tahun' => $m['tahun']],
                ['peringkat' => $peringkat, 'diskon_persen' => 50]
            );
        }
    }

    // Tampilkan daftar siswa
    public function index()
    {
        // Batasi tampilan data per halaman menjadi 5
        $items = Siswa::with(['kelas.kompetensi', 'spp'])->orderBy('nama')->paginate(5);
        return view('admin.siswa.index', compact('items'));
    }

    // Halaman create siswa
    public function create()
    {
        $kelas = Kelas::with('kompetensi')->orderBy('nama_kelas')->get();
        $spp = Spp::orderByDesc('tahun')->get(['id_spp', 'tahun', 'nominal']);
        return view('admin.siswa.create', compact('kelas', 'spp'));
    }

    // Simpan siswa baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nisn' => ['required', 'size:10', 'regex:/^[0-9]+$/', 'unique:siswa,nisn'],
            'nis' => ['required', 'size:8', 'regex:/^[0-9]+$/'],
            'nama' => ['required', 'string', 'max:35', 'regex:/^[A-Za-z\s]+$/'],
            'id_kelas' => ['required', 'exists:kelas,id_kelas'],
            'alamat' => ['nullable', 'string'],
            'no_telp' => ['nullable', 'string', 'max:13'],
            'id_spp' => ['required', 'exists:spp,id_spp'],
            'status_sosial' => ['required', 'string', 'in:normal,kurang_mampu'],
            'prestasi_peringkat' => ['nullable', 'integer', 'in:1,2,3'],
            'prestasi_mulai_bulan' => ['nullable', 'string', 'max:10'],
            'prestasi_mulai_tahun' => ['nullable', 'string', 'size:4'],
        ]);

        $prestasiPeringkat = $validated['prestasi_peringkat'] ?? null;
        $prestasiMulaiBulan = $validated['prestasi_mulai_bulan'] ?? null;
        $prestasiMulaiTahun = $validated['prestasi_mulai_tahun'] ?? null;
        unset($validated['prestasi_peringkat'], $validated['prestasi_mulai_bulan'], $validated['prestasi_mulai_tahun']);

        $siswa = Siswa::create($validated);
        $this->syncPrestasiDiskon($siswa->nisn, $prestasiPeringkat ? (int) $prestasiPeringkat : null, $prestasiMulaiBulan, $prestasiMulaiTahun);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Siswa berhasil ditambahkan']);
        }
        return redirect()->route('admin.siswa.index')
            ->with('success', 'Siswa berhasil ditambahkan')
            ->with('success_add', 'Siswa berhasil ditambahkan');
    }

    // Update siswa
    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nisn' => ['required', 'size:10', 'regex:/^[0-9]+$/', 'unique:siswa,nisn,' . $siswa->getKey() . ',nisn'],
            'nis' => ['required', 'size:8', 'regex:/^[0-9]+$/'],
            'nama' => ['required', 'string', 'max:35', 'regex:/^[A-Za-z\s]+$/'],
            'id_kelas' => ['required', 'exists:kelas,id_kelas'],
            'alamat' => ['nullable', 'string'],
            'no_telp' => ['nullable', 'string', 'max:13'],
            'id_spp' => ['required', 'exists:spp,id_spp'],
            'status_sosial' => ['required', 'string', 'in:normal,kurang_mampu'],
            'prestasi_peringkat' => ['nullable', 'integer', 'in:1,2,3'],
            'prestasi_mulai_bulan' => ['nullable', 'string', 'max:10'],
            'prestasi_mulai_tahun' => ['nullable', 'string', 'size:4'],
        ]);

        $prestasiPeringkat = $validated['prestasi_peringkat'] ?? null;
        $prestasiMulaiBulan = $validated['prestasi_mulai_bulan'] ?? null;
        $prestasiMulaiTahun = $validated['prestasi_mulai_tahun'] ?? null;
        unset($validated['prestasi_peringkat'], $validated['prestasi_mulai_bulan'], $validated['prestasi_mulai_tahun']);

        // Jika nisn berubah, karena ini PK dan route key, kita update seluruh field termasuk nisn
        $siswa->update($validated);

        $this->syncPrestasiDiskon($siswa->nisn, $prestasiPeringkat ? (int) $prestasiPeringkat : null, $prestasiMulaiBulan, $prestasiMulaiTahun);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Siswa berhasil diperbarui']);
        }
        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil diperbarui');
    }

    // Detail siswa
    public function show(Request $request, Siswa $siswa)
    {
        $siswa->load(['kelas.kompetensi', 'spp']);

        $prestasiRecords = PrestasiDiskon::where('nisn', $siswa->nisn)
            ->orderByDesc('tahun')
            ->orderByRaw("FIELD(bulan,'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember')")
            ->get();

        // Kelompokkan bulan yang sudah dibayar per tahun untuk siswa ini
        $paidMonthsByYear = \App\Models\Pembayaran::where('nisn', $siswa->nisn)
            ->select('bulan_dibayar', 'tahun_dibayar')
            ->orderBy('tahun_dibayar')
            ->orderByRaw("FIELD(bulan_dibayar,'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember')")
            ->get()
            ->groupBy('tahun_dibayar');

        // Tahun yang tersedia dari riwayat pembayaran
        $availableYears = $paidMonthsByYear->keys()->values();

        // Tahun dipilih dari query (?year=) dan harus termasuk dalam availableYears jika ada
        $selectedYear = $request->query('year');
        if ($selectedYear && !$availableYears->contains($selectedYear)) {
            $selectedYear = null;
        }
        if (!$selectedYear) {
            $selectedYear = $availableYears->last() ?? now()->year;
        }

        // Riwayat pembayaran terbaru, difilter per tahun jika ada
        $recentPembayaranQuery = \App\Models\Pembayaran::where('nisn', $siswa->nisn);
        if ($selectedYear) {
            $recentPembayaranQuery->where('tahun_dibayar', $selectedYear);
        }
        $recentPembayaran = $recentPembayaranQuery
            ->orderByDesc('tgl_bayar')
            ->limit(5)
            ->get();

        return view('admin.siswa.show', compact(
            'siswa',
            'prestasiRecords',
            'recentPembayaran',
            'paidMonthsByYear',
            'availableYears',
            'selectedYear'
        ));
    }

    // Halaman edit siswa
    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::with('kompetensi')->orderBy('nama_kelas')->get();
        $spp = Spp::orderByDesc('tahun')->get(['id_spp', 'tahun', 'nominal']);
        $prestasiAktif = PrestasiDiskon::where('nisn', $siswa->nisn)
            ->orderBy('tahun')
            ->orderByRaw("FIELD(bulan,'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember')")
            ->first();
        return view('admin.siswa.edit', compact('siswa', 'kelas', 'spp', 'prestasiAktif'));
    }

    // Hapus siswa
    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        if (request()->wantsJson()) {
            return response()->json(['message' => 'Siswa berhasil dihapus']);
        }
        return redirect()->route('admin.siswa.index')
            ->with('success', 'Siswa berhasil dihapus')
            ->with('success_delete', 'Siswa berhasil dihapus');
    }
}
