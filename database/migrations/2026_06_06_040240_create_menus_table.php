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
    Schema::create('menus', function (Blueprint $table) {
        $table->id();
        $table->string('nama_menu');
        $table->text('deskripsi')->nullable(); // Deskripsi makanan, boleh kosong
        $table->integer('harga'); // Menggunakan integer agar mudah dikalkulasi
        $table->string('kategori'); // Contoh: "makanan", "minuman", "cemilan"
        $table->boolean('is_tersedia')->default(true); // Stok ready atau habis
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
