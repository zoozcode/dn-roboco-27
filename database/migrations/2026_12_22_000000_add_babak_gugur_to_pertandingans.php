<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Babak gugur memakai tabel pertandingans yang sama.
 * - tim_a_id / tim_b_id boleh kosong (lawan baru diketahui setelah babak sebelumnya selesai)
 * - kolom penghubung supaya pemenang otomatis naik ke laga berikutnya
 * Aman dijalankan ulang.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pertandingans', function (Blueprint $table) {
            if (! Schema::hasColumn('pertandingans', 'posisi')) {
                $table->unsignedSmallInteger('posisi')->nullable();        // urutan laga dalam satu tahap
            }
            if (! Schema::hasColumn('pertandingans', 'menang_ke_id')) {
                $table->unsignedBigInteger('menang_ke_id')->nullable();    // laga tujuan sang pemenang
                $table->char('menang_ke_slot', 1)->nullable();             // a / b
            }
            if (! Schema::hasColumn('pertandingans', 'kalah_ke_id')) {
                $table->unsignedBigInteger('kalah_ke_id')->nullable();     // laga tujuan yang kalah (juara 3)
                $table->char('kalah_ke_slot', 1)->nullable();
            }
        });

        $kolom = collect(Schema::getColumns('pertandingans'))->keyBy('name');

        foreach (['tim_a_id', 'tim_b_id'] as $nama) {
            if (isset($kolom[$nama]) && ! $kolom[$nama]['nullable']) {
                Schema::table('pertandingans', function (Blueprint $table) use ($nama) {
                    $table->unsignedBigInteger($nama)->nullable()->change();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::table('pertandingans', function (Blueprint $table) {
            foreach (['posisi', 'menang_ke_id', 'menang_ke_slot', 'kalah_ke_id', 'kalah_ke_slot'] as $k) {
                if (Schema::hasColumn('pertandingans', $k)) {
                    $table->dropColumn($k);
                }
            }
        });
    }
};
