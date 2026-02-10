<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Petugas;

class PetugasSeeder extends Seeder
{
    public function run(): void
    {
        Petugas::updateOrCreate(
            ['username' => 'admin'],
            [
                'password' => Hash::make('password1123'),
                'nama_petugas' => 'Admin SPP',
                'level' => 'admin',
            ]
        );

        Petugas::updateOrCreate(
            ['username' => 'petugas1'],
            [
                'password' => Hash::make('password123'),
                'nama_petugas' => 'Petugas SPP',
                'level' => 'petugas',
            ]
        );
    }
}
