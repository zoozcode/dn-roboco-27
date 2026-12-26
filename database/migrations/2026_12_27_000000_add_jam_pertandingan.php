<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Jam pertandingan Robot Soccer (2 ronde x 3 menit + 1 menit pergantian sisi).
 * Disimpan di server supaya ruang wasit dan layar skor publik selalu sama.
 *   jam_fase      : null | ronde1 | sisi | ronde2 | selesai
 *   jam_sisa      : detik tersisa saat jam terakhir dijeda / dimulai
 *   jam_mulai_at  : waktu jam terakhir dijalankan; null = sedang dijeda
 * Aman dijalankan ulang.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pertandingans', function (Blueprint $table) {
            if (! Schema::hasColumn('pertandingans', 'jam_fase')) {
                $table->string('jam_fase', 10)->nullable();
                $table->unsignedSmallInteger('jam_sisa')->nullable();
                $table->timestamp('jam_mulai_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pertandingans', function (Blueprint $table) {
            if (Schema::hasColumn('pertandingans', 'jam_fase')) {
                $table->dropColumn(['jam_fase', 'jam_sisa', 'jam_mulai_at']);
            }
        });
    }
};
