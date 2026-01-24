<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';

    protected $fillable = [
        'nama_produk',
        'harga',
        'stok',
        'kategori_id',
        'gambar_produk'
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer'
    ];

    // relasi belongs to kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Relasi: Produk has many Transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'produk_id');
    }

    // Helper: Format harga ke Rupiah
    public function getHargaFormatAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // Helper: Get URL gambar
    public function getGambarUrlAttribute()
    {
        if ($this->gambar_produk) {
            return asset('storage/' . $this->gambar_produk);
        }
        return asset('images/no-image.png');
    }
}
