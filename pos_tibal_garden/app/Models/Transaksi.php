<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';
    protected $fillable = [
        'kode_pesanan',
        'nama_pelanggan',
        'user_id',
        'metode_pembayaran',
        'total_bayar',
        'uang_diterima',
        'kembalian',
        'keep_change',
        'status'
    ];

    // Relasi Many-to-Many ke tabel produks melalui pivot detil_transaksis
    public function detil()
    {
        return $this->belongsToMany(Produk::class, 'detil_transaksis', 'transaksi_id', 'produk_id')
                    ->withPivot('variasi', 'qty', 'subtotal')
                    ->withTimestamps();
    }
}