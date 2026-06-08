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
    Schema::create('tables', function (Blueprint $table) {
        $table->id(); // ID otomatis (Primary Key)
        $table->string('nomor_meja')->unique(); // Contoh: "Meja 01", "Meja 02"
        $table->enum('status', ['kosong', 'terisi'])->default('kosong'); // Status meja
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tables');
    }
};
