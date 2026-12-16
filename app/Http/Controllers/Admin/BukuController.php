<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::with('kategori')
            ->orderBy('judul')
            ->get();

        return view('admin.data-buku', compact('buku'));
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
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'judul'       => 'required|string|max:150',
            'deskripsi'   => 'nullable|string',
            'harga'       => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')
                ->store('produk', 'public');
        }

        return $data;
    }

    public function show(Buku $buku)
    {
        return redirect()->route('admin.buku.index');
    }

    public function edit(Buku $buku)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.buku.edit', compact('buku', 'kategori'));
    }

    public function update(Request $request, Buku $buku)
    {
        $coverLama = $buku->cover;

        $data = $this->validasi($request);

        $buku->update($data);

        if (isset($data['cover']) && $coverLama) {
            Storage::disk('public')->delete($coverLama);
        }

        return redirect()->route('admin.buku.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return redirect()->route('admin.buku.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
