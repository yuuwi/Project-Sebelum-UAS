<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_barang',
        'kategori',
        'harga_beli',
        'harga_jual',
        'stok',
        'gambar',
    ];

    /**
     * Gambar bawaan seeder disimpan sebagai nama file (public/img),
     * gambar hasil upload disimpan sebagai path (public/uploads/products/...).
     */
    public function getGambarUrlAttribute(): string
    {
        return str_contains($this->gambar, '/')
            ? asset($this->gambar)
            : asset('img/' . $this->gambar);
    }
}
