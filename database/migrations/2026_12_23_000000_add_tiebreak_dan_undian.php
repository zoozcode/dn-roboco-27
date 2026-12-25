<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * - pertandingans: skor tie-break babak gugur (adu penalti / ronde tambahan), dicatat TERPISAH dari skor utama
 * - grup_tim: nomor undian bila peringkat grup masih sama persis setelah head-to-head
 * Aman dijalankan ulang.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pertandingans', function (Blueprint $table) {
            if (! Schema::hasColumn('pertandingans', 'tb_jenis')) {
                $table->string('tb_jenis', 12)->nullable();             // perpanjangan / penalti
                $table->unsignedSmallInteger('tb_a')->nullable();
                $table->unsignedSmallInteger('tb_b')->nullable();
            }
        });

        Schema::table('grup_tim', function (Blueprint $table) {
            if (! Schema::hasColumn('grup_tim', 'undian')) {
                $table->unsignedSmallInteger('undian')->nullable();     // 1 = peringkat terbaik di antara tim yang diundi
            }
        });
    }

    public function down(): void
    {
        Schema::table('pertandingans', function (Blueprint $table) {
            foreach (['tb_jenis', 'tb_a', 'tb_b'] as $k) {
                if (Schema::hasColumn('pertandingans', $k)) {
                    $table->dropColumn($k);
                }
            }
        });
        Schema::table('grup_tim', function (Blueprint $table) {
            if (Schema::hasColumn('grup_tim', 'undian')) {
                $table->dropColumn('undian');
            }
        });
    }
};
