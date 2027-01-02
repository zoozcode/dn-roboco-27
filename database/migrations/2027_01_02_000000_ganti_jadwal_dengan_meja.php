<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Jam pertandingan diganti meja + urutan antrean.
 * Robot Sumo: meja A1 & A2. Robot Soccer: meja B1 & B2. Kolom 'arena' menyimpan kode meja; 'urutan' nomor antrean di meja itu.
 * Laga yang sudah ada diberi meja + urutan menurut jadwal lamanya, lalu kolom 'jadwal' dihapus.
 */
return new class extends Migration
{
    private const MEJA = ['Robot Sumo' => ['A1', 'A2'], 'Robot Soccer' => ['B1', 'B2']];

    public function up(): void
    {
        if (! Schema::hasColumn('pertandingans', 'urutan')) {
            Schema::table('pertandingans', function (Blueprint $t) {
                $t->unsignedSmallInteger('urutan')->nullable()->index();
            });
        }
        if (! Schema::hasColumn('pertandingans', 'arena')) {
            Schema::table('pertandingans', function (Blueprint $t) {
                $t->string('arena', 30)->nullable();
            });
        }

        $adaJadwal = Schema::hasColumn('pertandingans', 'jadwal');

        foreach (self::MEJA as $kategori => $daftar) {
            $laga = DB::table('pertandingans')->where('kategori', $kategori);
            $laga = $adaJadwal ? $laga->orderByRaw('jadwal is null')->orderBy('jadwal')->orderBy('id') : $laga->orderBy('id');

            $nomor = array_fill_keys($daftar, 0);
            $i = 0;
            foreach ($laga->get(['id']) as $l) {
                $meja = $daftar[$i % count($daftar)];
                DB::table('pertandingans')->where('id', $l->id)->update(['arena' => $meja, 'urutan' => ++$nomor[$meja]]);
                $i++;
            }
        }

        if ($adaJadwal) {
            Schema::table('pertandingans', function (Blueprint $t) {
                $t->dropColumn('jadwal');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('pertandingans', 'jadwal')) {
            Schema::table('pertandingans', function (Blueprint $t) {
                $t->dateTime('jadwal')->nullable();
            });
        }
        if (Schema::hasColumn('pertandingans', 'urutan')) {
            Schema::table('pertandingans', function (Blueprint $t) {
                $t->dropColumn('urutan');
            });
        }
    }
};
