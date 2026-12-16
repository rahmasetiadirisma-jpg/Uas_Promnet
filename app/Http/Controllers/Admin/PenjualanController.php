<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    // Menampilkan daftar penjualan
    public function index(Request $request)
    {
        $semuaPesanan = Pesanan::orderByDesc('created_at')->get();

        $semuaTransaksi = $semuaPesanan->groupBy(function ($item) {
            return $item->kode_pesanan
                ?? 'PESANAN-' . $item->id;
        });

        $totalTransaksi = $semuaTransaksi->count();

        $totalMenunggu = $semuaTransaksi->filter(function ($items) {
            return $items->first()->status === 'Menunggu';
        })->count();

        $totalPendapatan = $semuaPesanan->sum('total_harga');

        // Pencarian transaksi
        $search = trim($request->input('search', ''));

        $transaksi = $semuaTransaksi->filter(function ($items, $kode) use ($search) {

            if ($search === '') {
                return true;
            }

            $pelanggan = $items->first();

            return stripos($kode, $search) !== false
                || stripos($pelanggan->nama_pelanggan, $search) !== false
                || stripos($pelanggan->no_hp, $search) !== false;
        });

        return view('admin.penjualan.index', compact(
            'totalTransaksi',
            'totalMenunggu',
            'totalPendapatan',
            'search',
            'transaksi'
        ));
    }

    // Melihat detail transaksi
    public function show($kodePesanan)
    {
        if (str_starts_with($kodePesanan, 'PESANAN-')) {

            $id = (int) str_replace('PESANAN-', '', $kodePesanan);

            $items = Pesanan::whereNull('kode_pesanan')
                ->where('id', $id)
                ->get();

        } else {

            $items = Pesanan::where('kode_pesanan', $kodePesanan)
                ->orderBy('id')
                ->get();
        }

        abort_if($items->isEmpty(), 404);

        $pelanggan = $items->first();
        $totalPerTransaksi = $items->sum('total_harga');

        return view('admin.penjualan.show', compact(
            'items',
            'pelanggan',
            'totalPerTransaksi',
            'kodePesanan'
        ));
    }

    // Mengubah status pesanan
    public function updateStatus(Request $request, $kodePesanan)
    {
        $data = $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai,Dibatalkan',
        ]);

        if (str_starts_with($kodePesanan, 'PESANAN-')) {

            $id = (int) str_replace('PESANAN-', '', $kodePesanan);

            $jumlah = Pesanan::whereNull('kode_pesanan')
                ->where('id', $id)
                ->update(['status' => $data['status']]);

        } else {

            $jumlah = Pesanan::where('kode_pesanan', $kodePesanan)
                ->update(['status' => $data['status']]);
        }

        if ($jumlah === 0) {
            return back()->with('error', 'Pesanan tidak ditemukan.');
        }

        return back()->with(
            'success',
            'Status pesanan berhasil diperbarui.'
        );
    }
}
