-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 29 Mar 2026 pada 15.54
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbumkmjian`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `harga`, `stok`, `gambar`) VALUES
(2, 'Lukisan Eren Yeager', 300000, 8, 'wp4769472-aesthetic-attack-on-titan-wallpapers.jpg'),
(3, 'Lukisan Yuta Okkotsu', 400000, 15, '396638-wallpaper-jujutsu-kaisen-yuta-okkotsu-4k-hd.jpg'),
(4, 'Lukisan Gojo Satoru', 500000, 10, 'purple-power-gojo-pfp-d70mnu3hsl3zcat4.jpg'),
(5, 'Lukisan Megumi Fushiguro', 600000, 10, 'jujutsu-kaisen-megumi-fushiguro-summon-wallpaper-2560x1080_14.jpg'),
(6, 'Lukisan Mikasa Ackerman', 500000, 10, 'mikasa-ackerman-6000x4751-10471.jpg'),
(7, 'Lukisan Rintaro Tsumugi', 400000, 8, 'Rintaro Tsumugi _ The Fragrant Flower Blooms with Dignity.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk_masuk`
--

CREATE TABLE `produk_masuk` (
  `id_masuk` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `id_staf` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk_masuk`
--

INSERT INTO `produk_masuk` (`id_masuk`, `tanggal`, `id_staf`) VALUES
(1, '2026-03-29', NULL),
(2, '2026-03-29', NULL),
(3, '2026-03-29', NULL),
(4, '2026-03-29', NULL),
(5, '2026-03-29', NULL),
(6, '2026-03-29', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk_masuk_detail`
--

CREATE TABLE `produk_masuk_detail` (
  `id_detail` int(11) NOT NULL,
  `id_masuk` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk_masuk_detail`
--

INSERT INTO `produk_masuk_detail` (`id_detail`, `id_masuk`, `id_produk`, `jumlah`) VALUES
(5, 3, 2, 2),
(6, 3, 3, 3),
(7, 3, 4, 1),
(8, 4, 5, 3),
(9, 5, 6, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `staf`
--

CREATE TABLE `staf` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staf','pemilik') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `staf`
--

INSERT INTO `staf` (`id`, `nama`, `username`, `password`, `role`) VALUES
(6, 'Yuta', 'rika', '0192023a7bbd73250516f069df18b500', 'admin'),
(7, 'Najwa ', 'admin', '0192023a7bbd73250516f069df18b500', 'pemilik'),
(8, 'Eren', 'mikasa', '0192023a7bbd73250516f069df18b500', 'staf');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `produk_masuk`
--
ALTER TABLE `produk_masuk`
  ADD PRIMARY KEY (`id_masuk`);

--
-- Indeks untuk tabel `produk_masuk_detail`
--
ALTER TABLE `produk_masuk_detail`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indeks untuk tabel `staf`
--
ALTER TABLE `staf`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `produk_masuk`
--
ALTER TABLE `produk_masuk`
  MODIFY `id_masuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `produk_masuk_detail`
--
ALTER TABLE `produk_masuk_detail`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `staf`
--
ALTER TABLE `staf`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
