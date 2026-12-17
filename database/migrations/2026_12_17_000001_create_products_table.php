<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Zie DATABASE.md voor het volledige schema.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // WAAROM uniek: zo komt "Halfvolle melk" en "halfvolle  melk" maar één keer in de tabel.
            $table->string('normalized_name')->unique();
            $table->string('category')->nullable();
            $table->string('default_unit')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
