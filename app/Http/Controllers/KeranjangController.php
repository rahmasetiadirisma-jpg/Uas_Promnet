<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class KeranjangController extends Controller
{
    // Menampilkan isi keranjang
    public function index()
    {
        $keranjang = session()->get('keranjang', []);

        $daftarBuku = Buku::with('kategori')
            ->whereIn('id', array_keys($keranjang))
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($keranjang as $id => $jumlah) {

            if (!$daftarBuku->has($id)) {
                unset($keranjang[$id]);
                continue;
            }

            $buku = $daftarBuku->get($id);
            $subtotal = $buku->harga * $jumlah;

            $items[] = [
                'buku' => $buku,
                'jumlah' => $jumlah,
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
        }

        session()->put('keranjang', $keranjang);

        return view('user.keranjang.index', compact(
            'items',
            'total'
        ));
    }

    // Menambahkan menu ke keranjang
    public function tambah(Buku $buku)
    {
        if ($buku->stok < 1) {
            return back()->with('error', 'Menu sedang habis.');
        }

        $keranjang = session()->get('keranjang', []);

        $jumlahSekarang = $keranjang[$buku->id] ?? 0;

        if ($jumlahSekarang >= $buku->stok) {
            return back()->with(
                'error',
                'Jumlah pesanan sudah mencapai batas stok.'
            );
        }

        $keranjang[$buku->id] = $jumlahSekarang + 1;

        session()->put('keranjang', $keranjang);

        return redirect()->route('user.keranjang.index')
            ->with('success', 'Menu berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah menu
    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        if (!session()->has('keranjang.' . $buku->id)) {
            return back()->with('error', 'Menu tidak ditemukan di keranjang.');
        }

        if ($data['jumlah'] > $buku->stok) {
            return back()->with(
                'error',
                'Jumlah melebihi stok yang tersedia: ' . $buku->stok
            );
        }

        $keranjang = session()->get('keranjang', []);

        $keranjang[$buku->id] = $data['jumlah'];

        session()->put('keranjang', $keranjang);

        return back()->with('success', 'Jumlah menu berhasil diperbarui.');
    }

    // Menghapus menu dari keranjang
    public function hapus(Buku $buku)
    {
        $keranjang = session()->get('keranjang', []);

        unset($keranjang[$buku->id]);

        session()->put('keranjang', $keranjang);

        return back()->with('success', 'Menu berhasil dihapus dari keranjang.');
    }

    
    // Menampilkan halaman checkout
    public function checkout()
    {
        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('user.keranjang.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $daftarBuku = Buku::with('kategori')
            ->whereIn('id', array_keys($keranjang))
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($keranjang as $id => $jumlah) {

            $buku = $daftarBuku->get($id);

            if (!$buku || $jumlah < 1 || $jumlah > $buku->stok) {
                return redirect()->route('user.keranjang.index')
                    ->with('error', 'Stok menu berubah. Periksa kembali keranjang.');
            }

            $subtotal = $buku->harga * $jumlah;

            $items[] = [
                'buku' => $buku,
                'jumlah' => $jumlah,
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
        }

        return view('user.keranjang.checkout', compact(
            'items',
            'total'
        ));
    }

    // Memproses checkout
    public function prosesCheckout(Request $request)
    {
        $data = $request->validate([
    'nama_pelanggan' => 'required|string|max:100',
    'no_hp' => [
        'required',
        'string',
        'max:20',
        'regex:/^[0-9+\-\s()]+$/',
    ],
    'alamat' => 'required|string|max:1000',
    'catatan' => 'nullable|string|max:1000',
        ]);

        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('user.keranjang.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $kodePesanan = 'KIARA-' . now()->format('YmdHis')
            . '-' . strtoupper(Str::random(4));

        $ringkasanItems = [];
        $totalPesanan = 0;

        DB::transaction(function () use (
            $keranjang,
            $data,
            $kodePesanan,
            &$ringkasanItems,
            &$totalPesanan
        ) {

            $daftarBuku = Buku::whereIn('id', array_keys($keranjang))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Periksa seluruh stok terlebih dahulu
            foreach ($keranjang as $id => $jumlah) {

                $menu = $daftarBuku->get($id);

                if (!$menu || $jumlah < 1 || $menu->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'keranjang' => 'Stok menu tidak mencukupi. Silakan periksa keranjang.',
                    ]);
                }
            }

            // Simpan semua menu dalam satu transaksi
            foreach ($keranjang as $id => $jumlah) {

                $menu = $daftarBuku->get($id);

                $subtotal = $menu->harga * $jumlah;

                Pesanan::create([
                    'kode_pesanan' => $kodePesanan,
                    'nama_pelanggan' => $data['nama_pelanggan'],
                    'no_hp' => $data['no_hp'],
                    'alamat' => $data['alamat'],
                    'catatan' => $data['catatan'] ?? null,
                    'buku_id' => $menu->id,
                    'nama_menu' => $menu->judul,
                    'harga_satuan' => $menu->harga,
                    'jumlah' => $jumlah,
                    'total_harga' => $subtotal,
                    'status' => 'Menunggu',
                ]);

                // Kurangi stok menu
                $menu->decrement('stok', $jumlah);

                $ringkasanItems[] = [
                    'nama_menu' => $menu->judul,
                    'harga_satuan' => $menu->harga,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                ];

                $totalPesanan += $subtotal;
            }
        });

        // Kosongkan keranjang setelah transaksi berhasil
        session()->forget('keranjang');

        return redirect()->route('user.keranjang.sukses')
            ->with('pesanan_sukses', [
                'kode_pesanan' => $kodePesanan,
                'nama_pelanggan' => $data['nama_pelanggan'],
                'items' => $ringkasanItems,
                'total' => $totalPesanan,
            ]);
    }

    // Menampilkan halaman pesanan berhasil
    public function sukses()
    {
        $pesanan = session('pesanan_sukses');

        if (!$pesanan) {
            return redirect()->route('user.katalog-buku');
        }

        return view('user.keranjang.sukses', compact('pesanan'));
    }
}


