<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Zie DATABASE.md voor het volledige schema.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // WAAROM uniek: hetzelfde kasticket mag nooit twee keer in de voorraad komen.
            $table->string('scan_id')->unique();
            $table->string('store_name');
            $table->date('purchase_date');
            $table->dateTime('confirmed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
