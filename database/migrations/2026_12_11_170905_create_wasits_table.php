<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Aman dijalankan ulang: setiap langkah dicek dulu, jadi migration yang pernah gagal di tengah
 * (MySQL tidak membatalkan perubahan tabel) bisa dilanjutkan tanpa error "Duplicate column".
 */
return new class extends Migration
{
    public function up(): void
    {
        // Peran akun. Akun yang sudah ada otomatis menjadi 'admin'.
        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 20)->default('admin')->index();
            });
        }

        // Profil wasit (login memakai tabel users)
        if (! Schema::hasTable('wasits')) {
            Schema::create('wasits', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
                $table->string('nama', 100);
                $table->string('no_telpon', 20)->nullable();
                $table->string('kategori', 20)->nullable();   // peran wasit: 'Robot Sumo' atau 'Robot Soccer' (kosong = boleh keduanya)
                $table->boolean('aktif')->default(true);
                $table->timestamps();
            });
        }

        // Kolom durasi + relasi wasit pada pertandingan (tabel pertandingans dibuat oleh migration grup)
        if (Schema::hasTable('pertandingans')) {
            if (! Schema::hasColumn('pertandingans', 'durasi')) {
                Schema::table('pertandingans', function (Blueprint $table) {
                    $table->unsignedSmallInteger('durasi')->default(15)->after('jadwal'); // menit, untuk cek bentrok
                });
            }

            $sudahAdaFk = collect(Schema::getForeignKeys('pertandingans'))
                ->contains(fn ($fk) => in_array('wasit_id', $fk['columns'], true));

            if (! $sudahAdaFk) {
                Schema::table('pertandingans', function (Blueprint $table) {
                    $table->foreign('wasit_id')->references('id')->on('wasits')->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pertandingans')) {
            Schema::table('pertandingans', function (Blueprint $table) {
                $table->dropForeign(['wasit_id']);
                $table->dropColumn('durasi');
            });
        }
        Schema::dropIfExists('wasits');
        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};
