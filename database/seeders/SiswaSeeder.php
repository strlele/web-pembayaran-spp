<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Spp;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus jika perlu reset data awal (opsional)
        // Siswa::truncate();

        $kelas = Kelas::orderBy('nama_kelas')->first();
        $spp = Spp::orderByDesc('tahun')->first();

        if (!$kelas || !$spp) {
            // Tidak ada data referensi, lewati seeding siswa
            return;
        }

        $data = [
            [
                'nisn' => '1234567890',
                'nis' => '12345678',
                'nama' => 'Budi Santoso',
                'id_kelas' => $kelas->id_kelas,
                'alamat' => 'Jl. Merdeka No. 1',
                'no_telp' => '081234567890',
                'id_spp' => $spp->id_spp,
            ],
            [
                'nisn' => '9876543210',
                'nis' => '87654321',
                'nama' => 'Siti Aminah',
                'id_kelas' => $kelas->id_kelas,
                'alamat' => 'Jl. Pahlawan No. 2',
                'no_telp' => '081298765432',
                'id_spp' => $spp->id_spp,
            ],
        ];

        foreach ($data as $row) {
            Siswa::updateOrCreate(['nisn' => $row['nisn']], $row);
        }
    }
}
