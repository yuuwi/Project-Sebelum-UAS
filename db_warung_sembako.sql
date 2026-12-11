-- Database: db_warung_sembako (Toko Sembako Agung)
-- Import: phpMyAdmin > Import, atau: mysql -u root < db_warung_sembako.sql
CREATE DATABASE IF NOT EXISTS `db_warung_sembako` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_warung_sembako`;
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `migrations`, `users`, `password_reset_tokens`, `failed_jobs`, `personal_access_tokens`, `products`, `articles`, `company_profiles`, `galleries`;

CREATE TABLE `migrations` (`id` int unsigned NOT NULL AUTO_INCREMENT, `migration` varchar(255) NOT NULL, `batch` int NOT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `users` (`id` bigint unsigned NOT NULL AUTO_INCREMENT, `name` varchar(255) NOT NULL, `email` varchar(255) NOT NULL, `email_verified_at` timestamp NULL DEFAULT NULL, `password` varchar(255) NOT NULL, `remember_token` varchar(100) DEFAULT NULL, `created_at` timestamp NULL DEFAULT NULL, `updated_at` timestamp NULL DEFAULT NULL, PRIMARY KEY (`id`), UNIQUE KEY `users_email_unique` (`email`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `password_reset_tokens` (`email` varchar(255) NOT NULL, `token` varchar(255) NOT NULL, `created_at` timestamp NULL DEFAULT NULL, PRIMARY KEY (`email`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `failed_jobs` (`id` bigint unsigned NOT NULL AUTO_INCREMENT, `uuid` varchar(255) NOT NULL, `connection` text NOT NULL, `queue` text NOT NULL, `payload` longtext NOT NULL, `exception` longtext NOT NULL, `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`id`), UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `personal_access_tokens` (`id` bigint unsigned NOT NULL AUTO_INCREMENT, `tokenable_type` varchar(255) NOT NULL, `tokenable_id` bigint unsigned NOT NULL, `name` varchar(255) NOT NULL, `token` varchar(64) NOT NULL, `abilities` text, `last_used_at` timestamp NULL DEFAULT NULL, `expires_at` timestamp NULL DEFAULT NULL, `created_at` timestamp NULL DEFAULT NULL, `updated_at` timestamp NULL DEFAULT NULL, PRIMARY KEY (`id`), UNIQUE KEY `personal_access_tokens_token_unique` (`token`), KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `products` (`id` bigint unsigned NOT NULL AUTO_INCREMENT, `nama_barang` varchar(255) NOT NULL, `kategori` varchar(255) NOT NULL, `harga_beli` int NOT NULL, `harga_jual` int NOT NULL, `stok` int NOT NULL, `gambar` varchar(255) NOT NULL, `created_at` timestamp NULL DEFAULT NULL, `updated_at` timestamp NULL DEFAULT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `articles` (`id` bigint unsigned NOT NULL AUTO_INCREMENT, `judul` varchar(255) NOT NULL, `penulis` varchar(255) NOT NULL, `isi` text NOT NULL, `gambar` varchar(255) DEFAULT NULL, `created_at` timestamp NULL DEFAULT NULL, `updated_at` timestamp NULL DEFAULT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `company_profiles` (`id` bigint unsigned NOT NULL AUTO_INCREMENT, `nama_usaha` varchar(255) NOT NULL, `tagline` varchar(255) DEFAULT NULL, `deskripsi` text NOT NULL, `visi` text, `misi` text, `alamat` varchar(255) NOT NULL, `telepon` varchar(30) NOT NULL, `email` varchar(255) NOT NULL, `jam_operasional` varchar(255) DEFAULT NULL, `created_at` timestamp NULL DEFAULT NULL, `updated_at` timestamp NULL DEFAULT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `galleries` (`id` bigint unsigned NOT NULL AUTO_INCREMENT, `judul` varchar(255) NOT NULL, `keterangan` varchar(255) DEFAULT NULL, `gambar` varchar(255) NOT NULL, `created_at` timestamp NULL DEFAULT NULL, `updated_at` timestamp NULL DEFAULT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('1','2014_10_12_000000_create_users_table','1');
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('2','2014_10_12_100000_create_password_reset_tokens_table','1');
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('3','2019_08_19_000000_create_failed_jobs_table','1');
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('4','2019_12_14_000001_create_personal_access_tokens_table','1');
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('5','2026_10_12_122729_create_products_table','1');
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('6','2026_12_01_000001_create_articles_table','1');
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('7','2026_12_01_000002_create_company_profiles_table','1');
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('8','2026_12_01_000003_create_galleries_table','1');

INSERT INTO `users` (`id`,`name`,`email`,`email_verified_at`,`password`,`remember_token`,`created_at`,`updated_at`) VALUES ('1','Admin Toko Sembako Agung','admin@sembako.com',NULL,'$2y$12$WO2L.QmBBxv235WL4t9c0eNpcBsqIeKZfgqxKjZHLvgKSAfiivfXe',NULL,'2026-12-11 08:59:06','2026-12-11 08:59:06');

INSERT INTO `products` (`id`,`nama_barang`,`kategori`,`harga_beli`,`harga_jual`,`stok`,`gambar`,`created_at`,`updated_at`) VALUES ('1','Beras Pandan Wangi 5kg','Beras','68000','75000','20','beras.jpg','2026-12-11 08:59:06','2026-12-11 08:59:06');
INSERT INTO `products` (`id`,`nama_barang`,`kategori`,`harga_beli`,`harga_jual`,`stok`,`gambar`,`created_at`,`updated_at`) VALUES ('2','Minyak Goreng Bimoli 2L','Minyak','32000','36000','15','minyak.jpg','2026-12-11 08:59:06','2026-12-11 08:59:06');
INSERT INTO `products` (`id`,`nama_barang`,`kategori`,`harga_beli`,`harga_jual`,`stok`,`gambar`,`created_at`,`updated_at`) VALUES ('3','Gula Pasir Gulaku 1kg','Gula','15000','17500','30','gula.jpg','2026-12-11 08:59:06','2026-12-11 08:59:06');
INSERT INTO `products` (`id`,`nama_barang`,`kategori`,`harga_beli`,`harga_jual`,`stok`,`gambar`,`created_at`,`updated_at`) VALUES ('4','Telur Ayam 1kg','Telur','26000','29000','25','telur.jpg','2026-12-11 08:59:06','2026-12-11 08:59:06');
INSERT INTO `products` (`id`,`nama_barang`,`kategori`,`harga_beli`,`harga_jual`,`stok`,`gambar`,`created_at`,`updated_at`) VALUES ('5','Tepung Terigu Segitiga Biru 1kg','Tepung','11000','13000','18','tepung terigu.jpg','2026-12-11 08:59:06','2026-12-11 08:59:06');
INSERT INTO `products` (`id`,`nama_barang`,`kategori`,`harga_beli`,`harga_jual`,`stok`,`gambar`,`created_at`,`updated_at`) VALUES ('6','Susu Kental Manis Frisian Flag','Susu','10000','12000','40','susu.jpg','2026-12-11 08:59:06','2026-12-11 08:59:06');
INSERT INTO `products` (`id`,`nama_barang`,`kategori`,`harga_beli`,`harga_jual`,`stok`,`gambar`,`created_at`,`updated_at`) VALUES ('7','Garam Cap Kapal 250g','Bumbu','2500','3500','50','garam.jpg','2026-12-11 08:59:06','2026-12-11 08:59:06');
INSERT INTO `products` (`id`,`nama_barang`,`kategori`,`harga_beli`,`harga_jual`,`stok`,`gambar`,`created_at`,`updated_at`) VALUES ('8','Kecap Manis Bango 520ml','Bumbu','21000','24500','12','kecap.jpg','2026-12-11 08:59:06','2026-12-11 08:59:06');
INSERT INTO `products` (`id`,`nama_barang`,`kategori`,`harga_beli`,`harga_jual`,`stok`,`gambar`,`created_at`,`updated_at`) VALUES ('9','Mie Instant Indomie Goreng (Dus)','Mie','108000','115000','10','indomie.jpg','2026-12-11 08:59:06','2026-12-11 08:59:06');
INSERT INTO `products` (`id`,`nama_barang`,`kategori`,`harga_beli`,`harga_jual`,`stok`,`gambar`,`created_at`,`updated_at`) VALUES ('10','Teh Celup Sosro 30s','Minuman','6000','8000','35','teh.jpg','2026-12-11 08:59:06','2026-12-11 08:59:06');

INSERT INTO `articles` (`id`,`judul`,`penulis`,`isi`,`gambar`,`created_at`,`updated_at`) VALUES ('1','Tips Memilih Beras Berkualitas untuk Keluarga','Admin','Beras berkualitas baik memiliki butir yang utuh, warna putih bersih, dan tidak berbau apek. Hindari beras yang banyak patahan atau terlihat berkutu. Simpan beras di wadah tertutup rapat dan kering agar tahan lama.',NULL,'2026-12-11 08:59:06','2026-12-11 08:59:06');
INSERT INTO `articles` (`id`,`judul`,`penulis`,`isi`,`gambar`,`created_at`,`updated_at`) VALUES ('2','Stok Minyak Goreng dan Gula Aman Menjelang Akhir Tahun','Admin','Toko Sembako Agung memastikan stok minyak goreng, gula pasir, dan tepung terigu tersedia cukup menghadapi kebutuhan akhir tahun. Pelanggan dapat membeli eceran maupun partai besar dengan harga bersaing.',NULL,'2026-12-11 08:59:06','2026-12-11 08:59:06');

INSERT INTO `company_profiles` (`id`,`nama_usaha`,`tagline`,`deskripsi`,`visi`,`misi`,`alamat`,`telepon`,`email`,`jam_operasional`,`created_at`,`updated_at`) VALUES ('1','Toko Sembako Agung','Kebutuhan pokok keluarga, lengkap dan terjangkau','Toko Sembako Agung adalah penyedia kebutuhan pokok dan sembako terlengkap yang berkomitmen menyajikan produk berkualitas tinggi dengan harga terjangkau bagi masyarakat. Kami melayani pembelian eceran maupun grosir dengan pelayanan yang ramah dan cepat.','Menjadi toko sembako pilihan utama keluarga dengan produk berkualitas dan harga bersaing.','Menyediakan produk sembako yang segar dan higienis.
Menjaga harga tetap terjangkau.
Memberikan pelayanan yang ramah, cepat, dan jujur.','Jl. Raya Serang, Olex, Balaraja','+62 851-2996-5791','info@tokosembakoagung.com','Senin - Minggu: 07.00 - 21.00 WIB','2026-12-11 08:59:06','2026-12-11 08:59:06');

INSERT INTO `galleries` (`id`,`judul`,`keterangan`,`gambar`,`created_at`,`updated_at`) VALUES ('1','Rak Beras & Tepung','Berbagai pilihan beras dan tepung terigu','img/beras.jpg','2026-12-11 08:59:06','2026-12-11 08:59:06');
INSERT INTO `galleries` (`id`,`judul`,`keterangan`,`gambar`,`created_at`,`updated_at`) VALUES ('2','Minyak Goreng','Stok minyak goreng kemasan','img/minyak.jpg','2026-12-11 08:59:06','2026-12-11 08:59:06');
INSERT INTO `galleries` (`id`,`judul`,`keterangan`,`gambar`,`created_at`,`updated_at`) VALUES ('3','Kebutuhan Dapur','Gula, garam, dan bumbu dapur','img/gula.jpg','2026-12-11 08:59:06','2026-12-11 08:59:06');

SET FOREIGN_KEY_CHECKS=1;
