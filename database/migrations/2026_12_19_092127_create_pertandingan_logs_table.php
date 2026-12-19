<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Aman dijalankan ulang (setiap langkah dicek dulu). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pertandingans', function (Blueprint $table) {
            if (! Schema::hasColumn('pertandingans', 'mulai_at')) {
                $table->dateTime('mulai_at')->nullable()->after('status');
            }
            if (! Schema::hasColumn('pertandingans', 'selesai_at')) {
                $table->dateTime('selesai_at')->nullable()->after('mulai_at');
            }
        });

        // Riwayat setiap aksi wasit (mulai, skor naik/turun, selesai) untuk audit
        if (! Schema::hasTable('pertandingan_logs')) {
            Schema::create('pertandingan_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pertandingan_id')->constrained('pertandingans')->cascadeOnDelete();
                $table->unsignedBigInteger('wasit_id')->nullable();
                $table->string('aksi', 20);            // mulai, tambah, kurang, selesai, batal
                $table->char('tim', 1)->nullable();     // a / b
                $table->unsignedSmallInteger('skor_a')->default(0);
                $table->unsignedSmallInteger('skor_b')->default(0);
                $table->timestamps();
                $table->index('pertandingan_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pertandingan_logs');
        Schema::table('pertandingans', function (Blueprint $table) {
            $table->dropColumn(['mulai_at', 'selesai_at']);
        });
    }
};
