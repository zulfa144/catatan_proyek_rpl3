-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 06, 2026 at 08:39 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `catatan_proyek_rpl`
--

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `proyeks`
--

CREATE TABLE `proyeks` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `name_proyek` varchar(100) NOT NULL,
  `jenis_proyek` varchar(100) NOT NULL,
  `teknologi` varchar(100) NOT NULL,
  `deskripsi` text,
  `status_proyek` varchar(50) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `proyeks`
--

INSERT INTO `proyeks` (`id`, `user_id`, `name_proyek`, `jenis_proyek`, `teknologi`, `deskripsi`, `status_proyek`, `tanggal_mulai`, `tanggal_selesai`, `created_at`, `updated_at`) VALUES
(1, 1, 'Aplikasi Kasir Toko', 'Web', 'PHP, Laravel, MySQL, Bootstrap', 'Aplikasi sistem kasir untuk toko retail yang memiliki fitur manajemen produk, transaksi penjualan, laporan penjualan harian, dan manajemen stok barang. Aplikasi ini dirancang untuk membantu UMKM dalam mengelola penjualan mereka.', 'Selesai', '2026-06-06', '2026-06-11', '2026-06-05 20:36:50', '2026-06-05 20:42:18'),
(2, 3, 'Sistem Informasi Perpustakaan', 'Web', 'Laravel, PHP, MySQL, Bootstrap 5', 'Aplikasi web untuk mengelola sistem perpustakaan sekolah. Fitur meliputi: manajemen buku, peminjaman dan pengembalian buku, manajemen anggota perpustakaan, serta laporan statistik peminjaman buku bulanan.', 'Selesai', '2026-06-06', '2026-06-09', '2026-06-05 20:53:12', '2026-06-05 21:03:27'),
(3, 1, 'Aplikasi E-Commerce Mobile', 'Mobile', 'Flutter, Dart, Firebase', 'Aplikasi mobile untuk platform e-commerce yang memungkinkan pengguna berbelanja online, melihat katalog produk, melakukan pembayaran digital, dan tracking pesanan secara real-time.', 'Selesai', '2026-06-06', '2026-06-16', '2026-06-05 21:41:20', '2026-06-05 21:42:09'),
(4, 3, 'Aplikasi Kasir Toko', 'Web', 'PHP, Laravel, MySQL, Bootstrap', 'Agar memudahkan', 'Revisi', '2026-06-06', '2026-06-07', '2026-06-06 01:24:53', '2026-06-06 01:24:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'zulfa aulia', 'zulfa@gmail.com', '$2y$12$nd682XogaUAS1L823RJWvOeF0.blrnwx1sfr0WEsz5.8sD33Yd1Oe', '2026-06-05 08:25:45', '2026-06-05 08:25:45'),
(2, 'zulfa aulia', 'zulfa1@gmail.com', '$2y$12$jddclZMCHfUzuQTYKdcAq.ewgLZ9/ZYBF2pMt1Af3kna5rJmBHGvu', '2026-06-05 19:49:10', '2026-06-05 19:49:10'),
(3, 'serina', 'serina@gmail.com', '$2y$12$P/.bKi7LUP8/tX70hAZKcei1kluWvZqU6ToHQiqUsD72qPfcbTkwO', '2026-06-05 20:50:27', '2026-06-05 20:50:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `proyeks`
--
ALTER TABLE `proyeks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `proyeks`
--
ALTER TABLE `proyeks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `proyeks`
--
ALTER TABLE `proyeks`
  ADD CONSTRAINT `proyeks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
