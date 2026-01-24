<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis';

    protected $fillable = [
        'tanggal_transaksi',
        'produk_id',
        'jumlah_beli',
        'total_bayar'
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
        'jumlah_beli' => 'integer',
        'total_bayar' => 'decimal:2'
    ];

    // Relasi: Transaksi belongs to Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    // Helper: Format total bayar ke Rupiah
    public function getTotalFormatAttribute()
    {
        return 'Rp ' . number_format($this->total_bayar, 0, ',', '.');
    }
}
