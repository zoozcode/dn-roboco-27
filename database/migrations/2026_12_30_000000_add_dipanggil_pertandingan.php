<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('pertandingans', 'dipanggil_at')) {
            Schema::table('pertandingans', function (Blueprint $t) {
                $t->timestamp('dipanggil_at')->nullable();   // saat operator menekan "Panggil"
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pertandingans', 'dipanggil_at')) {
            Schema::table('pertandingans', function (Blueprint $t) {
                $t->dropColumn('dipanggil_at');
            });
        }
    }
};
