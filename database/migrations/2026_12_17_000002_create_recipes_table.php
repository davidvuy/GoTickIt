<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Zie DATABASE.md voor het volledige schema.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedInteger('portions');
            $table->text('instructions');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
