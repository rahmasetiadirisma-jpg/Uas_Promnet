<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda()
    {
        return view('user.home');
    }

    public function katalogBuku()
    {
        $buku = Buku::with('kategori')
            ->orderBy('judul')
            ->get();

        return view('user.buku.katalog', compact('buku'));
    }
}
