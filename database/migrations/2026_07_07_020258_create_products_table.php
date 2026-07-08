<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');         // Contoh: Kambing Etawa, Kambing PE
            $table->string('category');     // Jenis: Kambing Pedaging / Perah
            $table->double('weight');       // Bobot (Kg)
            $table->integer('age');         // Umur (Bulan)
            $table->bigInteger('price');    // Harga per ekor
            $table->integer('stock');       // Stok tersedia
            $table->text('description');    // Catatan kesehatan/vaksinasi
            $table->string('image')->nullable(); // Foto kambing
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
