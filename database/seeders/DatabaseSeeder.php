<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (password disimpan dalam bentuk hash bcrypt)
        User::updateOrCreate(
            ['email' => 'admin@sembako.com'],
            ['name' => 'Admin Toko Sembako Agung', 'password' => Hash::make('admin123')]
        );

        $this->call(ProductSeeder::class);

        CompanyProfile::create([
            'nama_usaha'      => 'Toko Sembako Agung',
            'tagline'         => 'Kebutuhan pokok keluarga, lengkap dan terjangkau',
            'deskripsi'       => 'Toko Sembako Agung adalah penyedia kebutuhan pokok dan sembako terlengkap yang berkomitmen menyajikan produk berkualitas tinggi dengan harga terjangkau bagi masyarakat. Kami melayani pembelian eceran maupun grosir dengan pelayanan yang ramah dan cepat.',
            'visi'            => 'Menjadi toko sembako pilihan utama keluarga dengan produk berkualitas dan harga bersaing.',
            'misi'            => "Menyediakan produk sembako yang segar dan higienis.\nMenjaga harga tetap terjangkau.\nMemberikan pelayanan yang ramah, cepat, dan jujur.",
            'alamat'          => 'Jl. Raya Serang, Olex, Balaraja',
            'telepon'         => '+62 851-2996-5791',
            'email'           => 'info@tokosembakoagung.com',
            'jam_operasional' => 'Senin - Minggu: 07.00 - 21.00 WIB',
        ]);

        Article::create([
            'judul'   => 'Tips Memilih Beras Berkualitas untuk Keluarga',
            'penulis' => 'Admin',
            'isi'     => 'Beras berkualitas baik memiliki butir yang utuh, warna putih bersih, dan tidak berbau apek. Hindari beras yang banyak patahan atau terlihat berkutu. Simpan beras di wadah tertutup rapat dan kering agar tahan lama.',
        ]);
        Article::create([
            'judul'   => 'Stok Minyak Goreng dan Gula Aman Menjelang Akhir Tahun',
            'penulis' => 'Admin',
            'isi'     => 'Toko Sembako Agung memastikan stok minyak goreng, gula pasir, dan tepung terigu tersedia cukup menghadapi kebutuhan akhir tahun. Pelanggan dapat membeli eceran maupun partai besar dengan harga bersaing.',
        ]);

        foreach ([
            ['Rak Beras & Tepung', 'Berbagai pilihan beras dan tepung terigu', 'img/beras.jpg'],
            ['Minyak Goreng', 'Stok minyak goreng kemasan', 'img/minyak.jpg'],
            ['Kebutuhan Dapur', 'Gula, garam, dan bumbu dapur', 'img/gula.jpg'],
        ] as [$judul, $ket, $gambar]) {
            Gallery::create(['judul' => $judul, 'keterangan' => $ket, 'gambar' => $gambar]);
        }
    }
}
