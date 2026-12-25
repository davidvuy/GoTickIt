<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->string('location')->nullable()->change();
            $table->boolean('is_opened')->default(false)->after('location');
            $table->date('check_on')->nullable()->after('is_opened');
        });
    }

    public function down(): void
    {
        if (DB::table('inventory_items')->whereNull('location')->exists()) {
            throw new RuntimeException('Vul eerst de ontbrekende bewaarplaatsen in. Het vorige schema vereist ze.');
        }

        Schema::table('inventory_items', function (Blueprint $table) {
            $table->string('location')->nullable(false)->change();
            $table->dropColumn(['is_opened', 'check_on']);
        });
    }
};
