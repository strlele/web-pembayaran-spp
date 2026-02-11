<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Kelas;
use App\Models\KompetensiKeahlian;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::with(['kompetensi'])->orderBy('nama_kelas')->get();
        $kompetensi = KompetensiKeahlian::orderBy('kode_kompetensi')->get();
        $tingkatList = ['X', 'XI', 'XII'];

        $items = null;
        $summary = null;
        $rekap = null;
        if ($request->hasAny(['periode', 'tgl_awal', 'tgl_akhir', 'bulan', 'tahun', 'tingkat', 'kode_kompetensi'])) {
            $query = $this->buildLaporanQuery($request);
            $summary = [
                'total_transaksi' => (clone $query)->count(),
                'total_nominal' => (int) (clone $query)->sum('jumlah_bayar'),
            ];
            $rekap = $this->buildRekap((clone $query)->get());
            $items = $query->orderByDesc('tgl_bayar')->paginate(10)->appends($request->query());
        }

        return view('admin.laporan.index', compact('kelas', 'kompetensi', 'tingkatList', 'items', 'summary', 'rekap'));
    }

    public function exportExcel(Request $request)
    {
        $data = $this->getLaporanData($request);
        // We will create an export class later, utilizing LaporanExport
        // For now, let's just make sure the controller logic exists.
        // Or we can use a simple collection export if the class is not mandatory yet,
        // but creating a dedicated export class is cleaner.

        // Note: You need to create App\Exports\LaporanExport class.
        $rekap = $this->buildRekap($data);
        return Excel::download(new \App\Exports\LaporanExport($data, $rekap), 'laporan-pembayaran.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getLaporanData($request);
        $summary = [
            'total_transaksi' => $data->count(),
            'total_nominal' => (int) $data->sum('jumlah_bayar'),
        ];
        $rekap = $this->buildRekap($data);
        $pdf = Pdf::loadView('admin.laporan.pdf', compact('data', 'summary', 'rekap', 'request'));
        return $pdf->download('laporan-pembayaran.pdf');
    }

    private function buildRekap(Collection $data): array
    {
        $rekapKelas = $data
            ->groupBy(function ($row) {
                $nama = (string) ($row->siswa?->kelas?->nama_kelas ?? '');
                $tingkat = $this->extractTingkat($nama);
                $kode = (string) ($row->siswa?->kelas?->kompetensi?->kode_kompetensi ?? '');
                if ($tingkat && $kode !== '') {
                    return $tingkat . '-' . $kode;
                }
                return $tingkat ?: 'unknown';
            })
            ->map(function ($rows) {
                $first = $rows->first();
                $nama = (string) ($first?->siswa?->kelas?->nama_kelas ?? '');
                $tingkat = $this->extractTingkat($nama);
                $kode = (string) ($first?->siswa?->kelas?->kompetensi?->kode_kompetensi ?? '');
                $label = $tingkat ?: '';
                if ($label !== '' && $kode !== '') {
                    $label = $label . '-' . $kode;
                }
                return [
                    'label' => $label !== '' ? $label : 'Tanpa Kelas',
                    'total_transaksi' => $rows->count(),
                    'total_nominal' => (int) $rows->sum('jumlah_bayar'),
                ];
            })
            ->sortByDesc('total_nominal')
            ->values();

        $rekapKompetensi = $data
            ->groupBy(fn ($row) => $row->siswa?->kelas?->kompetensi?->kode_kompetensi ?? 'unknown')
            ->map(function ($rows, $kode) {
                $first = $rows->first();
                $nama = $first?->siswa?->kelas?->kompetensi?->nama_kompetensi;
                $label = ($kode && $kode !== 'unknown')
                    ? (trim($kode . ' - ' . ($nama ?: '')))
                    : 'Tanpa Jurusan';

                return [
                    'label' => $label,
                    'kode_kompetensi' => $kode === 'unknown' ? null : $kode,
                    'total_transaksi' => $rows->count(),
                    'total_nominal' => (int) $rows->sum('jumlah_bayar'),
                ];
            })
            ->sortByDesc('total_nominal')
            ->values();

        return [
            'kelas' => $rekapKelas,
            'kompetensi' => $rekapKompetensi,
        ];
    }

    private function getLaporanData(Request $request)
    {
        return $this->buildLaporanQuery($request)->orderByDesc('tgl_bayar')->get();
    }

    private function buildLaporanQuery(Request $request): Builder
    {
        $request->validate([
            'periode' => ['nullable', 'string', 'in:semua,rentang,bulan,tahun'],
            'tgl_awal' => ['nullable', 'date'],
            'tgl_akhir' => ['nullable', 'date'],
            'bulan' => ['nullable', 'string', 'max:10'],
            'tahun' => ['nullable', 'string', 'size:4'],
            'tingkat' => ['nullable', 'string', 'in:X,XI,XII'],
            'kode_kompetensi' => ['nullable', 'string', 'max:25'],
        ]);

        $periode = $request->string('periode', 'rentang');

        $query = Pembayaran::with(['siswa.kelas.kompetensi', 'petugas', 'spp']);

        if ((string) $periode === 'rentang') {
            $tglAwal = $request->date('tgl_awal') ?? now()->startOfMonth();
            $tglAkhir = $request->date('tgl_akhir') ?? now();
            if ($tglAkhir->lt($tglAwal)) {
                [$tglAwal, $tglAkhir] = [$tglAkhir, $tglAwal];
            }
            $query->whereBetween('tgl_bayar', [$tglAwal->toDateString(), $tglAkhir->toDateString()]);
        } elseif ((string) $periode === 'bulan') {
            $bulan = (string) $request->string('bulan');
            $tahun = (string) $request->string('tahun', (string) now()->year);
            if ($bulan !== '') {
                $query->where('bulan_dibayar', $bulan);
            }
            $query->where('tahun_dibayar', $tahun);
        } elseif ((string) $periode === 'tahun') {
            $tahun = (string) $request->string('tahun', (string) now()->year);
            $query->where('tahun_dibayar', $tahun);
        }

        if ($request->filled('tingkat')) {
            $tingkat = (string) $request->string('tingkat');
            $query->whereHas('siswa.kelas', function ($q) use ($tingkat) {
                $q->where('nama_kelas', 'like', $tingkat . '%');
            });
        }

        if ($request->filled('kode_kompetensi')) {
            $kode = $request->string('kode_kompetensi');
            $query->whereHas('siswa.kelas.kompetensi', function ($q) use ($kode) {
                $q->where('kode_kompetensi', $kode);
            });
        }

        return $query;
    }

    private function extractTingkat(string $namaKelas): ?string
    {
        $namaKelas = trim($namaKelas);
        if ($namaKelas === '') {
            return null;
        }

        $upper = strtoupper($namaKelas);
        if (str_starts_with($upper, 'XII')) {
            return 'XII';
        }
        if (str_starts_with($upper, 'XI')) {
            return 'XI';
        }
        if (str_starts_with($upper, 'X')) {
            return 'X';
        }
        return null;
    }
}
