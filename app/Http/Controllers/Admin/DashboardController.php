<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung seluruh menu
        $totalMenu = Buku::count();

        // Menghitung menu yang tersedia
        $menuTersedia = Buku::where('stok', '>', 0)->count();

        // Menghitung menu yang habis
        $menuHabis = Buku::where('stok', 0)->count();

        // Menghitung seluruh kategori menu
        $totalKategori = Kategori::count();

        return view('admin.dashboard', compact(
            'totalMenu',
            'menuTersedia',
            'menuHabis',
            'totalKategori'
        ));
    }
}
