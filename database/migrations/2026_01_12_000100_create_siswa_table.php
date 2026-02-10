<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            // Primary key NISN (char 10)
            $table->char('nisn', 10)->primary();
            // NIS minimal 8 digit (char 8)
            $table->char('nis', 8);
            // Nama maksimal 35 karakter
            $table->string('nama', 35);
            // Relasi ke kelas dan spp
            $table->unsignedBigInteger('id_kelas');
            $table->text('alamat')->nullable();
            $table->string('no_telp', 13)->nullable();
            $table->unsignedBigInteger('id_spp');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
