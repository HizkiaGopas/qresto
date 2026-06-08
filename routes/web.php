<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request; // Tambahkan ini di atas jika belum ada

Route::get('/daftar-menu', function (Request $request) {
    // 1. Ambil parameter 'id_meja' dari URL. Jika tidak ada, default-nya '00'
    $id_meja = $request->query('id_meja', '00');
    
    // 2. Ambil data menu dari database
    $menu = DB::table('menus')->get();
    
    // 3. Lempar data menu DAN nomor meja ke file view
    return view('menu', [
        'daftar_menu' => $menu,
        'nomor_meja' => $id_meja
    ]);
});
