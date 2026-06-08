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
        Schema::table('menus', function (Blueprint $table) {
        // Menambahkan kolom stok berupa angka, default-nya 0 jika tidak diisi
        $table->integer('stok')->default(0)->after('harga');
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
        $table->dropColumn('stok');
        });
    }
};
