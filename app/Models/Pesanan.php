<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanans';

    protected $fillable = [
        'kode_pesanan',
        'nama_pelanggan',
        'no_hp',
        'alamat',
        'catatan',
        'buku_id',
        'nama_menu',
        'harga_satuan',
        'jumlah',
        'total_harga',
        'status',
    ];

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}
