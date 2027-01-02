<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('pertandingans', 'penentu')) {
            Schema::table('pertandingans', function (Blueprint $t) {
                $t->boolean('penentu')->default(false);   // true = laga penentu peringkat grup
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pertandingans', 'penentu')) {
            Schema::table('pertandingans', function (Blueprint $t) {
                $t->dropColumn('penentu');
            });
        }
    }
};
