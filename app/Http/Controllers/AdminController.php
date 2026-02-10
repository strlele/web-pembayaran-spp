<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Petugas;
use App\Models\Siswa;
use App\Models\Spp;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $year = (int) request()->query('tahun', Carbon::now()->year);
        if ($year < 2000 || $year > 2100) {
            $year = (int) Carbon::now()->year;
        }

        $now = Carbon::now();

        $monthly = Pembayaran::query()
            ->selectRaw('MONTH(tgl_bayar) as month_num')
            ->selectRaw('SUM(jumlah_bayar) as total_uang')
            ->selectRaw('COUNT(*) as total_transaksi')
            ->selectRaw('COUNT(DISTINCT nisn) as total_siswa')
            ->whereYear('tgl_bayar', $year)
            ->groupBy(DB::raw('MONTH(tgl_bayar)'))
            ->orderBy(DB::raw('MONTH(tgl_bayar)'))
            ->get();

        $monthlyTotalUang = array_fill(1, 12, 0);
        $monthlyTotalTransaksi = array_fill(1, 12, 0);
        $monthlyTotalSiswaDistinct = array_fill(1, 12, 0);

        foreach ($monthly as $row) {
            $m = (int) $row->month_num;
            if ($m >= 1 && $m <= 12) {
                $monthlyTotalUang[$m] = (int) $row->total_uang;
                $monthlyTotalTransaksi[$m] = (int) $row->total_transaksi;
                $monthlyTotalSiswaDistinct[$m] = (int) $row->total_siswa;
            }
        }

        $totalUangTahunIni = (int) Pembayaran::whereYear('tgl_bayar', $year)->sum('jumlah_bayar');
        $totalTransaksiTahunIni = (int) Pembayaran::whereYear('tgl_bayar', $year)->count();

        $pembayaranBulanIniQuery = Pembayaran::whereYear('tgl_bayar', $now->year)
            ->whereMonth('tgl_bayar', $now->month);

        $totalUangBulanIni = (int) $pembayaranBulanIniQuery->clone()->sum('jumlah_bayar');
        $totalTransaksiBulanIni = (int) $pembayaranBulanIniQuery->clone()->count();

        $totalSiswa = (int) Siswa::count();
        $totalPetugas = (int) Petugas::count();

        // Total siswa yang sudah bayar & belum bayar bulan ini (berdasarkan distinct NISN di tabel pembayaran)
        $totalSiswaSudahBayar = (int) $pembayaranBulanIniQuery->clone()->distinct('nisn')->count('nisn');
        $totalSiswaBelumBayar = max(0, $totalSiswa - $totalSiswaSudahBayar);

        $persentaseSiswaSudahBayar = $totalSiswa > 0
            ? (int) round(($totalSiswaSudahBayar / $totalSiswa) * 100)
            : 0;
        $persentaseSiswaBelumBayar = max(0, 100 - $persentaseSiswaSudahBayar);

        // Total tagihan bulanan per siswa (diasumsikan sama setiap bulan) berdasarkan nominal SPP
        $tagihanBulananSemuaSiswa = (int) Siswa::query()
            ->join('spp', 'siswa.id_spp', '=', 'spp.id_spp')
            ->sum('spp.nominal');

        // Total tagihan bulan ini = tagihan bulanan untuk semua siswa
        $tagihanBulanIni = $tagihanBulananSemuaSiswa;

        // Tunggakan bulan ini = total tagihan - total uang masuk bulan ini (tidak boleh negatif)
        $tunggakanBulanIni = max(0, $tagihanBulanIni - $totalUangBulanIni);

        $persentaseUangMasukBulanIni = $tagihanBulanIni > 0
            ? (int) round(min(100, ($totalUangBulanIni / $tagihanBulanIni) * 100))
            : 0;

        // Rata-rata pembayaran bulan ini per transaksi
        $rataRataBulanIni = $totalTransaksiBulanIni > 0
            ? (int) floor($totalUangBulanIni / $totalTransaksiBulanIni)
            : 0;

        // Pembayaran terbaru (untuk tabel di dashboard)
        $latestPembayaran = Pembayaran::with(['siswa.kelas', 'spp'])
            ->orderByDesc('tgl_bayar')
            ->limit(7)
            ->get();

        // Data grafik per bulan
        $chartLabels = collect(range(1, 12))
            ->map(fn($m) => Carbon::create($year, $m, 1)->translatedFormat('M'))
            ->values();
        $chartUang = collect(range(1, 12))->map(fn($m) => $monthlyTotalUang[$m])->values();
        $chartTransaksi = collect(range(1, 12))->map(fn($m) => $monthlyTotalTransaksi[$m])->values();
        $chartSiswa = collect(range(1, 12))->map(fn($m) => $monthlyTotalSiswaDistinct[$m])->values();

        // Untuk grafik: total tagihan per bulan (sama untuk tiap bulan) dan sisa tiap bulan
        $chartTagihan = collect(range(1, 12))
            ->map(fn() => $tagihanBulananSemuaSiswa)
            ->values();
        $chartSisa = collect(range(1, 12))
            ->map(fn($m) => max(0, $tagihanBulananSemuaSiswa - $monthlyTotalUang[$m]))
            ->values();

        return view('admin.dashboard', compact(
            'year',
            'totalUangTahunIni',
            'totalTransaksiTahunIni',
            'totalUangBulanIni',
            'totalTransaksiBulanIni',
            'totalSiswa',
            'totalPetugas',
            'totalSiswaSudahBayar',
            'totalSiswaBelumBayar',
            'tagihanBulanIni',
            'tunggakanBulanIni',
            'rataRataBulanIni',
            'persentaseSiswaSudahBayar',
            'persentaseSiswaBelumBayar',
            'persentaseUangMasukBulanIni',
            'latestPembayaran',
            'chartLabels',
            'chartUang',
            'chartTransaksi',
            'chartTagihan',
            'chartSisa',
            'chartSiswa'
        ));
    }
}
