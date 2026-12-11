<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Peran akun. Akun yang sudah ada otomatis menjadi 'admin'.
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('admin')->index();
        });

        // Profil wasit (login memakai tabel users)
        Schema::create('wasits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nama', 100);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::table('pertandingans', function (Blueprint $table) {
            $table->unsignedSmallInteger('durasi')->default(15)->after('jadwal'); // menit, dipakai cek bentrok
            $table->foreign('wasit_id')->references('id')->on('wasits')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pertandingans', function (Blueprint $table) {
            $table->dropForeign(['wasit_id']);
            $table->dropColumn('durasi');
        });
        Schema::dropIfExists('wasits');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
