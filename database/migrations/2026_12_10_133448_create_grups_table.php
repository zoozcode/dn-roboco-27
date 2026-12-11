<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Grup per kategori (Robot Sumo / Robot Soccer)
        Schema::create('grups', function (Blueprint $table) {
            $table->id();
            $table->string('kategori');
            $table->string('nama', 10); // A, B, C, ...
            $table->timestamps();
            $table->unique(['kategori', 'nama']);
        });

        // Anggota grup. unique(registrasi_id): satu tim hanya boleh di satu grup
        Schema::create('grup_tim', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grup_id')->constrained('grups')->cascadeOnDelete();
            $table->foreignId('registrasi_id')->constrained('registrasis')->cascadeOnDelete();
            $table->timestamps();
            $table->unique('registrasi_id');
        });

        // Pertandingan (babak grup sekarang, babak gugur nanti memakai tabel yang sama)
        Schema::create('pertandingans', function (Blueprint $table) {
            $table->id();
            $table->string('kategori');
            $table->string('tahap', 20)->default('grup'); // grup, qf, sf, final
            $table->foreignId('grup_id')->nullable()->constrained('grups')->cascadeOnDelete();
            $table->unsignedSmallInteger('ronde')->default(1);
            $table->foreignId('tim_a_id')->constrained('registrasis')->cascadeOnDelete();
            $table->foreignId('tim_b_id')->constrained('registrasis')->cascadeOnDelete();
            $table->dateTime('jadwal')->nullable();
            $table->unsignedBigInteger('wasit_id')->nullable(); // diisi di tahap wasit
            $table->string('status', 20)->default('scheduled'); // scheduled, live, finished
            $table->unsignedSmallInteger('skor_a')->nullable();
            $table->unsignedSmallInteger('skor_b')->nullable();
            $table->unsignedBigInteger('pemenang_id')->nullable();
            $table->timestamps();
            $table->index(['kategori', 'tahap', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pertandingans');
        Schema::dropIfExists('grup_tim');
        Schema::dropIfExists('grups');
    }
};
