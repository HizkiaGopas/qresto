<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    // Bersihkan data lama di tabel menus agar tidak menumpuk ganda
     DB::table('menus')->truncate();

    // Masukkan data baru lengkap dengan kolom STOK
     DB::table('menus')->insert([
            [
                'nama_menu' => 'Mie Bangladesh',
                'deskripsi' => 'Mie instan dengan bumbu rempah khas yang kental',
                'harga' => 15000,
                'kategori' => 'makanan',
                'stok' => 15, // Stok ada 15
                'is_tersedia' => true
            ],
            [
                'nama_menu' => 'Mie Goreng Mamak',
                'deskripsi' => 'Mie goreng pedas manis dengan telur dan sayuran',
                'harga' => 18000,
                'kategori' => 'makanan',
                'stok' => 5, // Stok tipis tinggal 5
                'is_tersedia' => true
            ],
            [
                'nama_menu' => 'Siomay & Batagor',
                'deskripsi' => 'Campur siomay dan batagor dengan bumbu kacang',
                'harga' => 12000,
                'kategori' => 'cemilan',
                'stok' => 0, // Sengaja diset HABIS untuk uji coba tombol
                'is_tersedia' => false
            ],
            [
                'nama_menu' => 'Kopi Susu Gula Aren',
                'deskripsi' => 'Es kopi susu dengan manisnya gula aren asli',
                'harga' => 18000,
                'kategori' => 'minuman',
                'stok' => 20, // Stok ada 20
                'is_tersedia' => true
         ]
        ]);
    }
}