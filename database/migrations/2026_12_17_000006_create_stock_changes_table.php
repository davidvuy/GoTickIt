<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Zie DATABASE.md voor het volledige schema.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_item_id')->constrained()->cascadeOnDelete();
            // Waarden: zie App\Enums\StockChangeType.
            $table->string('type');
            $table->decimal('amount', 10, 3);
            $table->foreignId('recipe_id')->nullable()->constrained()->nullOnDelete();
            // WAAROM: met deze sleutel herkennen we een dubbel verstuurd verzoek (dubbelklik, slechte wifi).
            $table->string('request_key')->index();
            $table->dateTime('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_changes');
    }
};
