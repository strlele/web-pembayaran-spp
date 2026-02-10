<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KompetensiKeahlian;

class KompetensiKeahlianSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode_kompetensi' => 'RPL', 'nama_kompetensi' => 'Rekayasa Perangkat Lunak'],
            ['kode_kompetensi' => 'TKJ', 'nama_kompetensi' => 'Teknik Komputer dan Jaringan'],
        ];

        foreach ($data as $row) {
            KompetensiKeahlian::updateOrCreate(
                ['kode_kompetensi' => $row['kode_kompetensi']],
                $row
            );
        }
    }
}
