<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::with('kategori')->orderBy('judul')->get();

        return view('route('admin.buku.index')', compact('buku'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $buku = new Buku();

        return view('admin.buku.create', compact('kategori', 'buku'));
    }


    public function store(Request $request)
{
    $data = $this->validasi($request);
 
    Buku::create($data);
 
    return redirect()->route('admin.buku.index')
        ->with('success', 'Buku berhasil ditambahkan.');
}
 
/**
 * Aturan validasi yang dipakai bersama oleh store() dan update().
 */
private function validasi(Request $request): array
{
    $data = $request->validate([
        'kategori_id' => 'required|exists:kategori,id',
        'judul'       => 'required|string|max:150',
        'deskripsi'   => 'nullable|string',
        'harga'       => 'required|integer|min:0',
        'stok'        => 'required|integer|min:0',
        'cover'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ($request->hasFile('cover')) {
        $data['cover'] = $request->file('cover')
            ->store('produk', 'public');
    }

    return $data;
}


    public function show(Buku $buku)
    {
        // diisi pada Langkah 10
    }

    public function edit(Buku $buku)
    {
        // diisi pada Langkah 7
    }

    public function update(Request $request, Buku $buku)
    {
        // diisi pada Langkah 8
    }

    public function destroy(Buku $buku)
    {
        // diisi pada Langkah 9
    }
}
