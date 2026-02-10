<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            // Pastikan kolom ada sebelum menambah FK
            if (Schema::hasColumn('siswa', 'id_kelas') && Schema::hasTable('kelas')) {
                $table->foreign('id_kelas')
                    ->references('id_kelas')->on('kelas')
                    ->onUpdate('cascade')->onDelete('restrict');
            }
            if (Schema::hasColumn('siswa', 'id_spp') && Schema::hasTable('spp')) {
                $table->foreign('id_spp')
                    ->references('id_spp')->on('spp')
                    ->onUpdate('cascade')->onDelete('restrict');
            }
        });
    }

    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            // Drop constraints if exist
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $doctrineTable = $sm->listTableDetails('siswa');
            if ($doctrineTable->hasForeignKey('siswa_id_kelas_foreign')) {
                $table->dropForeign('siswa_id_kelas_foreign');
            }
            if ($doctrineTable->hasForeignKey('siswa_id_spp_foreign')) {
                $table->dropForeign('siswa_id_spp_foreign');
            }
        });
    }
};
