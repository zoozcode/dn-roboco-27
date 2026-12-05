<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registrasis', function (Blueprint $table) {
            $table->id();
            $table->string("nama_tim");
            $table->enum("kategori", ["Robot Sumo", "Robot Soccer"]);
            $table->string("email_tim");
            $table->string("no_telpon");

            // anggota1
            $table->string("anggota1");
            $table->string("identitas1");
            $table->string("foto1");

            // anggota2
            $table->string("anggota2");
            $table->string("identitas2");
            $table->string("foto2");

            // anggota3 (hanya Robot Soccer, jadi boleh kosong)
            $table->string("anggota3")->nullable();
            $table->string("identitas3")->nullable();
            $table->string("foto3")->nullable();

            $table->string("bukti_pembayaran");

                // pending = baru daftar, approved = lolos verifikasi, rejected = ditolak
            $table->string('status', 10)->default('pending')->index();
            $table->string('catatan')->nullable(); // alasan jika ditolak
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrasis');
    }
};
