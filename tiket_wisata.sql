-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Jun 2025 pada 10.39
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tiket_wisata`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `booking`
--

CREATE TABLE `booking` (
  `id_booking` int(11) NOT NULL,
  `destinasi` enum('air_manis','harau','pagaruyung') NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_pembayaran` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `booking`
--

INSERT INTO `booking` (`id_booking`, `destinasi`, `tanggal`, `jumlah`, `created_at`, `total_pembayaran`) VALUES
(1, '', '2025-06-22', 3, '2025-06-12 15:38:22', 75000.00),
(2, '', '2025-06-22', 3, '2025-06-12 15:38:38', NULL),
(3, 'air_manis', '2025-06-15', 3, '2025-06-12 16:37:19', 75000.00),
(4, 'air_manis', '2025-06-15', 3, '2025-06-12 16:37:29', NULL),
(5, 'air_manis', '2025-06-15', 3, '2025-06-12 16:38:24', NULL),
(6, 'air_manis', '2025-06-15', 3, '2025-06-12 16:39:16', NULL),
(7, '', '2025-06-28', 6, '2025-06-12 16:47:26', 150000.00),
(8, 'air_manis', '2025-06-21', 6, '2025-06-12 17:28:29', 150000.00),
(9, 'air_manis', '2025-06-15', 2, '2025-06-12 17:44:16', 50000.00),
(10, 'air_manis', '2025-06-15', 6, '2025-06-12 17:45:29', 150000.00),
(11, 'air_manis', '2025-06-22', 1, '2025-06-12 17:51:35', 25000.00),
(12, 'harau', '2025-06-14', 1, '2025-06-12 17:54:39', 25000.00),
(13, 'air_manis', '2025-06-26', 2, '2025-06-13 03:18:13', 50000.00),
(14, 'air_manis', '2025-06-15', 2, '2025-06-13 03:20:47', 50000.00),
(15, 'air_manis', '2025-06-22', 2, '2025-06-13 03:24:52', 50000.00),
(16, 'air_manis', '2025-06-14', 2, '2025-06-13 03:36:30', 50000.00),
(17, 'air_manis', '2025-06-20', 1, '2025-06-13 03:41:54', 25000.00),
(18, 'air_manis', '2025-06-21', 1, '2025-06-13 03:43:49', 25000.00),
(19, 'air_manis', '2025-06-14', 2, '2025-06-13 05:38:52', 50000.00),
(20, 'air_manis', '2025-06-15', 2, '2025-06-13 05:51:00', 50000.00),
(21, 'air_manis', '2025-06-15', 2, '2025-06-13 05:57:16', 50000.00),
(22, 'air_manis', '2025-06-15', 2, '2025-06-13 06:02:51', 50000.00),
(23, '', '2025-06-21', 1, '2025-06-13 08:16:42', 25000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_booking` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `hp` varchar(20) NOT NULL,
  `metode` enum('transfer','qris','gopay','dana') NOT NULL,
  `waktu_pembayaran` timestamp NOT NULL DEFAULT current_timestamp(),
  `total` decimal(10,0) DEFAULT NULL,
  `bukti_pembayaran_path` varchar(255) DEFAULT NULL,
  `status_bukti` enum('pending','uploaded','verified','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_booking`, `nama`, `email`, `hp`, `metode`, `waktu_pembayaran`, `total`, `bukti_pembayaran_path`, `status_bukti`) VALUES
(1, 2, 'HABIB FARHAN', 'habibfarhan978@gmail.com', '0811237776893', 'transfer', '2025-06-12 15:38:38', 75000, NULL, 'pending'),
(2, 4, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-12 16:37:29', 75000, NULL, 'pending'),
(3, 5, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-12 16:38:24', 75000, NULL, 'pending'),
(4, 6, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-12 16:39:16', 75000, NULL, 'pending'),
(5, 7, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-12 16:47:26', 150000, NULL, 'pending'),
(6, 8, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'qris', '2025-06-12 17:28:29', 150000, NULL, 'pending'),
(7, 9, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-12 17:44:16', 50000, NULL, 'pending'),
(8, 10, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-12 17:45:29', 150000, NULL, 'pending'),
(9, 11, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-12 17:51:35', 25000, NULL, 'pending'),
(10, 12, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-12 17:54:39', 25000, NULL, 'pending'),
(11, 13, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-13 03:18:13', 50000, NULL, 'pending'),
(12, 14, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-13 03:20:47', 50000, NULL, 'pending'),
(13, 15, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-13 03:24:52', 50000, NULL, 'pending'),
(14, 16, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-13 03:36:30', 50000, 'bukti_684b9de181e7b_1749786081.pdf', 'uploaded'),
(15, 17, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-13 03:41:54', 25000, 'bukti_684b9e1e8acc4_1749786142.pdf', 'uploaded'),
(16, 18, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-13 03:43:49', 25000, 'bukti_684b9e84b78ae_1749786244.pdf', 'uploaded'),
(17, 19, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-13 05:38:52', 50000, 'bukti_684bb987000b2_1749793159.pdf', 'uploaded'),
(18, 20, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-13 05:51:00', 50000, NULL, 'pending'),
(19, 21, 'HABIB FARHAN', 'habibfarhan978@gmail.com', '98786754', 'transfer', '2025-06-13 05:57:16', 50000, NULL, 'pending'),
(20, 22, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'transfer', '2025-06-13 06:02:51', 50000, 'bukti_684bbf9a2e644_1749794714.pdf', 'uploaded'),
(21, 23, 'HABIB FARHAN', 'gamingcung434@gmail.com', '98786754', 'qris', '2025-06-13 08:16:42', 25000, 'bukti_684bde7cb1e07_1749802620.pdf', 'uploaded');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `created_at`, `role`) VALUES
(1, 'habib farhan', '$2y$10$ae6gz/rLh8Ix79YWN2t4XuEfJ.altLhuVXd3ff.KLjWvBqbYbG7E.', 'habibfarhan978@gmail.com', '2025-06-12 16:16:57', 'admin'),
(4, 'habib', '$2y$10$KjyuomJoSsdZp0hZ87p6LeUoSi/OAr.j7J5fgT3GQ15c3Axnc1ST.', 'rizah4007@gmail.com', '2025-06-13 07:50:36', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id_booking`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_booking` (`id_booking`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `booking`
--
ALTER TABLE `booking`
  MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_booking`) REFERENCES `booking` (`id_booking`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
