<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('prestasi_diskon', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->char('nisn', 10);
            $table->string('bulan', 10);
            $table->string('tahun', 4);
            $table->unsignedTinyInteger('peringkat');
            $table->unsignedTinyInteger('diskon_persen')->default(50);
            $table->timestamps();

            $table->foreign('nisn')->references('nisn')->on('siswa')->restrictOnDelete();
            $table->unique(['nisn', 'bulan', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestasi_diskon');
    }
};
