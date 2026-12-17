<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Zie DATABASE.md voor het volledige schema.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('food_recalls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('brand')->nullable();
            $table->string('lot_number')->nullable();
            $table->string('title');
            $table->text('instructions');
            $table->string('source_url');
            $table->date('published_on');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_recalls');
    }
};
