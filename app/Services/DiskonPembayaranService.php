<?php

namespace App\Services;

use App\Models\PrestasiDiskon;
use App\Models\Siswa;
use Illuminate\Support\Str;

class DiskonPembayaranService
{
    public const DISKON_SOSIAL_PERSEN = 70;
    public const DISKON_PRESTASI_PERSEN = 50;
    public const DISKON_PRESTASI_START_YEAR = 2026;

    public function hitung(string $nisn, string $bulan, string $tahun, int $nominal): array
    {
        $siswa = Siswa::query()->select(['nisn', 'status_sosial'])->where('nisn', $nisn)->first();

        $prestasi = PrestasiDiskon::query()
            ->where('nisn', $nisn)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        // Diskon prestasi hanya berlaku mulai tahun tertentu (misal 2026)
        $prestasiPersen = 0;
        if ($prestasi && (int) $tahun >= self::DISKON_PRESTASI_START_YEAR) {
            $prestasiPersen = (int) ($prestasi->diskon_persen ?? 0);
        }
        $sosialPersen = ($siswa && Str::lower((string) $siswa->status_sosial) === 'kurang_mampu') ? self::DISKON_SOSIAL_PERSEN : 0;

        $sisa1 = (int) $nominal;
        $potPrestasi = (int) floor($sisa1 * ($prestasiPersen / 100));
        $sisa2 = max(0, $sisa1 - $potPrestasi);

        $potSosial = (int) floor($sisa2 * ($sosialPersen / 100));
        $akhir = max(0, $sisa2 - $potSosial);

        $totalPot = $potPrestasi + $potSosial;

        $jenis = null;
        if ($prestasiPersen > 0 && $sosialPersen > 0) {
            $jenis = 'prestasi+kurang_mampu';
        } elseif ($prestasiPersen > 0) {
            $jenis = 'prestasi';
        } elseif ($sosialPersen > 0) {
            $jenis = 'kurang_mampu';
        }

        return [
            'nominal' => (int) $nominal,
            'diskon_jenis' => $jenis,
            'diskon_persen' => 0,
            'diskon_nominal' => (int) $totalPot,
            'diskon_prestasi_persen' => (int) $prestasiPersen,
            'diskon_prestasi_nominal' => (int) $potPrestasi,
            'diskon_sosial_persen' => (int) $sosialPersen,
            'diskon_sosial_nominal' => (int) $potSosial,
            'diskon_total_nominal' => (int) $totalPot,
            'jumlah_bayar' => (int) $akhir,
        ];
    }
}
