CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_produk` VARCHAR(255) NOT NULL,
  `kategori` VARCHAR(255) NOT NULL,
  `stok` INT NOT NULL,
  `harga` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tambah data sampel awal agar tabel tidak kosong saat web dibuka
INSERT INTO `products` (`nama_produk`, `kategori`, `stok`, `harga`, `created_at`, `updated_at`) VALUES
('Kopi Susu Gula Aren', 'Minuman', 50, 15000.00, NOW(), NOW()),
('Keripik Singkong Pedas', 'Makanan', 30, 12000.00, NOW(), NOW());
