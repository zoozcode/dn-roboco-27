<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adu penalti Robot Soccer dicatat tendangan demi tendangan.
 * pen_urut: satu huruf per tendangan, bergantian tim A, tim B, tim A, ...  g = gol, x = gagal. Contoh "gxgg" = A gol, B gagal, A gol, B gol.
 * tb_a / tb_b tetap menyimpan jumlah gol penalti tiap tim. Aman dijalankan ulang.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pertandingans', function (Blueprint $table) {
            if (! Schema::hasColumn('pertandingans', 'pen_urut')) {
                $table->string('pen_urut', 160)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pertandingans', function (Blueprint $table) {
            if (Schema::hasColumn('pertandingans', 'pen_urut')) {
                $table->dropColumn('pen_urut');
            }
        });
    }
};