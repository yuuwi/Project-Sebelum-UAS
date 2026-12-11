<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['nama_barang' => 'Beras Pandan Wangi 5kg', 'kategori' => 'Beras', 'harga_beli' => 68000, 'harga_jual' => 75000, 'stok' => 20, 'gambar' => 'beras.jpg'],
            ['nama_barang' => 'Minyak Goreng Bimoli 2L', 'kategori' => 'Minyak', 'harga_beli' => 32000, 'harga_jual' => 36000, 'stok' => 15, 'gambar' => 'minyak.jpg'],
            ['nama_barang' => 'Gula Pasir Gulaku 1kg', 'kategori' => 'Gula', 'harga_beli' => 15000, 'harga_jual' => 17500, 'stok' => 30, 'gambar' => 'gula.jpg'],
            ['nama_barang' => 'Telur Ayam 1kg', 'kategori' => 'Telur', 'harga_beli' => 26000, 'harga_jual' => 29000, 'stok' => 25, 'gambar' => 'telur.jpg'],
            ['nama_barang' => 'Tepung Terigu Segitiga Biru 1kg', 'kategori' => 'Tepung', 'harga_beli' => 11000, 'harga_jual' => 13000, 'stok' => 18, 'gambar' => 'tepung terigu.jpg'],
            ['nama_barang' => 'Susu Kental Manis Frisian Flag', 'kategori' => 'Susu', 'harga_beli' => 10000, 'harga_jual' => 12000, 'stok' => 40, 'gambar' => 'susu.jpg'],
            ['nama_barang' => 'Garam Cap Kapal 250g', 'kategori' => 'Bumbu', 'harga_beli' => 2500, 'harga_jual' => 3500, 'stok' => 50, 'gambar' => 'garam.jpg'],
            ['nama_barang' => 'Kecap Manis Bango 520ml', 'kategori' => 'Bumbu', 'harga_beli' => 21000, 'harga_jual' => 24500, 'stok' => 12, 'gambar' => 'kecap.jpg'],
            ['nama_barang' => 'Mie Instant Indomie Goreng (Dus)', 'kategori' => 'Mie', 'harga_beli' => 108000, 'harga_jual' => 115000, 'stok' => 10, 'gambar' => 'indomie.jpg'],
            ['nama_barang' => 'Teh Celup Sosro 30s', 'kategori' => 'Minuman', 'harga_beli' => 6000, 'harga_jual' => 8000, 'stok' => 35, 'gambar' => 'teh.jpg'],
        ];

        foreach ($products as $item) {
            Product::create($item);
        }
    }
}
