<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_changes', function (Blueprint $table) {
            // Eén actie mag meerdere pakken wijzigen, maar elk pak maar één keer.
            $table->unique(['request_key', 'inventory_item_id']);
            $table->dropIndex(['request_key']);
        });
    }

    public function down(): void
    {
        Schema::table('stock_changes', function (Blueprint $table) {
            $table->index('request_key');
            $table->dropUnique(['request_key', 'inventory_item_id']);
        });
    }
};
