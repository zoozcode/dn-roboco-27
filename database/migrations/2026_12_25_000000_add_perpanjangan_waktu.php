<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Babak gugur: seri -> perpanjangan waktu -> (bila masih seri) adu penalti.
 * ot_a / ot_b = skor perpanjangan, tb_a / tb_b = skor adu penalti. Aman dijalankan ulang.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pertandingans', function (Blueprint $table) {
            // Kolom adu penalti (biasanya dibuat migrasi 2026_12_23, dibuat di sini bila belum ada)
            if (! Schema::hasColumn('pertandingans', 'tb_jenis')) {
                $table->string('tb_jenis', 12)->nullable();             // perpanjangan / penalti
                $table->unsignedSmallInteger('tb_a')->nullable();
                $table->unsignedSmallInteger('tb_b')->nullable();
            }
            if (! Schema::hasColumn('pertandingans', 'ot_a')) {
                $table->unsignedSmallInteger('ot_a')->nullable();
                $table->unsignedSmallInteger('ot_b')->nullable();
            }
        });

        // Data uji dari versi sebelumnya: jenis "tambahan" kini bernama "perpanjangan" dan skornya pindah ke ot_*
        DB::table('pertandingans')->where('tb_jenis', 'tambahan')->update([
            'tb_jenis' => 'perpanjangan', 'ot_a' => DB::raw('tb_a'), 'ot_b' => DB::raw('tb_b'), 'tb_a' => null, 'tb_b' => null,
        ]);
    }

    public function down(): void
    {
        Schema::table('pertandingans', function (Blueprint $table) {
            foreach (['ot_a', 'ot_b'] as $k) {
                if (Schema::hasColumn('pertandingans', $k)) {
                    $table->dropColumn($k);
                }
            }
        });
    }
};
