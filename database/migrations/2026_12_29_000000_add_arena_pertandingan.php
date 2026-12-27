<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('pertandingans', 'arena')) {
            Schema::table('pertandingans', function (Blueprint $t) {
                $t->string('arena', 30)->nullable();   // mis. "Arena 2" / "Meja 1"
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pertandingans', 'arena')) {
            Schema::table('pertandingans', function (Blueprint $t) {
                $t->dropColumn('arena');
            });
        }
    }
};
