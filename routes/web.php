<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\SiswaAuthController;
use App\Http\Controllers\KompetensiKeahlianController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SppController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminPetugasController;
use App\Http\Controllers\AdminPembayaranController;
use App\Http\Controllers\SiswaPembayaranController;
use App\Models\Pembayaran;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('landing');
})->name('landing');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/siswa/login', [SiswaAuthController::class, 'showLogin'])->name('siswa.login');
Route::post('/siswa/login', [SiswaAuthController::class, 'login'])->name('siswa.login.perform');
Route::post('/siswa/logout', [SiswaAuthController::class, 'logout'])->name('siswa.logout');
Route::middleware('auth:siswa')->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', function () {
        $siswa = auth('siswa')->user();
        if (!$siswa) {
            abort(403);
        }

        $currentYear = now()->year;
        $allMonths = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

        // Total tagihan 1 tahun berdasarkan SPP yang terhubung ke siswa (jika ada)
        $nominalSpp = optional($siswa->spp)->nominal ?? 0;
        $totalTagihan = $nominalSpp * 12;

        // Total yang sudah dibayar sepanjang waktu
        $totalSudahBayar = Pembayaran::where('nisn', $siswa->nisn)->sum('jumlah_bayar');
        $sisaTagihan = max($totalTagihan - $totalSudahBayar, 0);

        // Bulan yang sudah dibayar untuk tahun berjalan
        $paidMonthsThisYear = Pembayaran::where('nisn', $siswa->nisn)
            ->where('tahun_dibayar', $currentYear)
            ->pluck('bulan_dibayar')
            ->values()
            ->all();

        $paidCountThisYear = count($paidMonthsThisYear);
        $totalMonthsYear = count($allMonths);

        // Status bulan ini
        $currentMonthName = $allMonths[now()->month - 1] ?? null;
        $bulanIniSudahBayar = $currentMonthName && in_array($currentMonthName, $paidMonthsThisYear, true);

        return view('siswa.dashboard', compact(
            'siswa',
            'currentYear',
            'allMonths',
            'totalTagihan',
            'totalSudahBayar',
            'sisaTagihan',
            'paidMonthsThisYear',
            'paidCountThisYear',
            'totalMonthsYear',
            'currentMonthName',
            'bulanIniSudahBayar'
        ));
    })->name('dashboard');
    Route::get('/history', [SiswaPembayaranController::class, 'history'])->name('history');
});

Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    // CRUD Petugas (manajemen user admin/petugas)
    Route::resource('petugas', AdminPetugasController::class)
        ->except(['show'])
        ->parameters(['petugas' => 'petugas'])
        ->names('petugas');
    // CRUD Kompetensi Keahlian
    Route::resource('kompetensi', KompetensiKeahlianController::class)
        ->parameters(['kompetensi' => 'kompetensi'])
        ->names('kompetensi');

    // CRUD Kelas
    Route::resource('kelas', KelasController::class)
        ->parameters(['kelas' => 'kelas'])
        ->names('kelas');

    // CRUD SPP
    Route::resource('spp', SppController::class)
        ->parameters(['spp' => 'spp'])
        ->names('spp');

    // CRUD Siswa
    Route::resource('siswa', SiswaController::class)
        ->parameters(['siswa' => 'siswa'])
        ->names('siswa');

    // Entri Pembayaran (Admin)
    Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran', [AdminPembayaranController::class, 'store'])->name('pembayaran.store');
    Route::get('/pembayaran/history', [AdminPembayaranController::class, 'history'])->name('pembayaran.history');
    Route::delete('/pembayaran/history', [AdminPembayaranController::class, 'bulkDelete'])->name('pembayaran.history.delete');
    Route::get('/pembayaran/{pembayaran}/kwitansi', [AdminPembayaranController::class, 'kwitansiPdf'])->name('pembayaran.kwitansi');
    Route::get('/pembayaran/paid-months', [AdminPembayaranController::class, 'paidMonths'])->name('pembayaran.paid_months');
    Route::get('/pembayaran/siswa-search', [AdminPembayaranController::class, 'siswaSearch'])->name('pembayaran.siswa_search');
    Route::get('/pembayaran/preview-diskon', [AdminPembayaranController::class, 'previewDiskon'])->name('pembayaran.preview_diskon');

    // Laporan
    Route::get('/laporan', [\App\Http\Controllers\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/excel', [\App\Http\Controllers\LaporanController::class, 'exportExcel'])->name('laporan.excel');
    Route::get('/laporan/pdf', [\App\Http\Controllers\LaporanController::class, 'exportPdf'])->name('laporan.pdf');
});

Route::middleware(['auth', 'isPetugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');
    Route::get('/pembayaran', [PetugasController::class, 'pembayaran'])->name('pembayaran');
    Route::post('/pembayaran', [PetugasController::class, 'store'])->name('pembayaran.store');
    Route::get('/pembayaran/history', [PetugasController::class, 'history'])->name('pembayaran.history');
    Route::get('/pembayaran/{pembayaran}/kwitansi', [PetugasController::class, 'kwitansiPdf'])->name('pembayaran.kwitansi');
    Route::get('/siswa/{nisn}', [PetugasController::class, 'siswaLookup'])->name('siswa.lookup');
    Route::get('/pembayaran/paid-months', [PetugasController::class, 'paidMonths'])->name('pembayaran.paid_months');
    Route::get('/pembayaran/siswa-search', [PetugasController::class, 'siswaSearch'])->name('pembayaran.siswa_search');
    Route::get('/pembayaran/preview-diskon', [PetugasController::class, 'previewDiskon'])->name('pembayaran.preview_diskon');
});
