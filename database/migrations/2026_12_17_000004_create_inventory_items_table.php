<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Zie DATABASE.md voor het volledige schema.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // WAAROM nullable: een restje ("soep van gisteren") heeft geen product, enkel een leftover_name.
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('receipt_id')->nullable()->constrained()->nullOnDelete();
            $table->string('leftover_name')->nullable();
            $table->string('brand')->nullable();
            $table->string('lot_number')->nullable();
            $table->decimal('quantity', 10, 3);
            $table->string('unit');
            $table->string('location');
            $table->date('expiry_date')->nullable();
            // Waarden: zie App\Enums\ExpiryType.
            $table->string('expiry_type')->nullable();
            $table->dateTime('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
