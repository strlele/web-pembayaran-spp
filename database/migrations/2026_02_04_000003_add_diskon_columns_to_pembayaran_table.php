<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            if (!Schema::hasColumn('pembayaran', 'diskon_jenis')) {
                $table->string('diskon_jenis', 30)->nullable()->after('id_spp');
            }
            if (!Schema::hasColumn('pembayaran', 'diskon_persen')) {
                $table->unsignedTinyInteger('diskon_persen')->nullable()->after('diskon_jenis');
            }
            if (!Schema::hasColumn('pembayaran', 'diskon_nominal')) {
                $table->integer('diskon_nominal')->nullable()->after('diskon_persen');
            }

            if (!Schema::hasColumn('pembayaran', 'diskon_prestasi_persen')) {
                $table->unsignedTinyInteger('diskon_prestasi_persen')->nullable()->after('diskon_nominal');
            }
            if (!Schema::hasColumn('pembayaran', 'diskon_prestasi_nominal')) {
                $table->integer('diskon_prestasi_nominal')->nullable()->after('diskon_prestasi_persen');
            }
            if (!Schema::hasColumn('pembayaran', 'diskon_sosial_persen')) {
                $table->unsignedTinyInteger('diskon_sosial_persen')->nullable()->after('diskon_prestasi_nominal');
            }
            if (!Schema::hasColumn('pembayaran', 'diskon_sosial_nominal')) {
                $table->integer('diskon_sosial_nominal')->nullable()->after('diskon_sosial_persen');
            }
            if (!Schema::hasColumn('pembayaran', 'diskon_total_nominal')) {
                $table->integer('diskon_total_nominal')->nullable()->after('diskon_sosial_nominal');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            foreach ([
                'diskon_total_nominal',
                'diskon_sosial_nominal',
                'diskon_sosial_persen',
                'diskon_prestasi_nominal',
                'diskon_prestasi_persen',
                'diskon_nominal',
                'diskon_persen',
                'diskon_jenis',
            ] as $col) {
                if (Schema::hasColumn('pembayaran', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
