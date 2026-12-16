<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    // Menampilkan form pemesanan
    public function create(Buku $buku)
    {
        if ($buku->stok < 1) {
            return redirect()->route('user.katalog-buku')
                ->with('error', 'Maaf, menu sedang habis.');
        }

        return view('user.pesanan.create', compact('buku'));
    }

    // Menyimpan pesanan pelanggan
    public function store(Request $request, Buku $buku)
    {
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'catatan' => 'nullable|string',
            'jumlah' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($data, $buku) {

            // Mengunci data menu selama transaksi
            $menu = Buku::whereKey($buku->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan stok masih mencukupi
            if ($menu->stok < $data['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok tidak mencukupi. Stok tersedia: '
                        . $menu->stok,
                ]);
            }

            // Menghitung total harga
            $total = $menu->harga * $data['jumlah'];

            // Menyimpan pesanan
            Pesanan::create([
                'nama_pelanggan' => $data['nama_pelanggan'],
                'no_hp' => $data['no_hp'],
                'alamat' => $data['alamat'],
                'catatan' => $data['catatan'] ?? null,
                'buku_id' => $menu->id,
                'nama_menu' => $menu->judul,
                'harga_satuan' => $menu->harga,
                'jumlah' => $data['jumlah'],
                'total_harga' => $total,
                'status' => 'Menunggu',
            ]);

            // Mengurangi stok secara otomatis
            $menu->decrement('stok', $data['jumlah']);
        });

        return redirect()->route('user.katalog-buku')
            ->with('success', 'Pesanan berhasil dibuat! Terima kasih telah memesan di Rumah Makan Kiara.');
    }
}
