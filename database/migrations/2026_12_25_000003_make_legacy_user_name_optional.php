<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Alleen oudere databanken hebben een naamveld. Bestaande namen blijven bewaard.
        if (Schema::hasColumn('users', 'name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('name')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('users', 'name')) {
            return;
        }

        if (DB::table('users')->whereNull('name')->exists()) {
            throw new RuntimeException('Naam kan niet opnieuw verplicht worden zolang er accounts zonder naam zijn.');
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->nullable(false)->change();
        });
    }
};
