<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('koreksi_skor')) {
            return;
        }
        Schema::create('koreksi_skor', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('pertandingan_id')->index();   // tanpa foreign key: catatan tetap ada walau laga di-reset
            $t->unsignedBigInteger('user_id')->nullable();
            $t->string('nama', 100);                               // admin yang mengubah
            $t->string('jenis', 12);                               // koreksi | buka
            $t->string('kategori', 20)->nullable();
            $t->string('laga', 190);                               // ringkasan laga saat diubah
            $t->string('alasan', 255);
            $t->text('sebelum')->nullable();
            $t->text('sesudah')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('koreksi_skor');
    }
};
