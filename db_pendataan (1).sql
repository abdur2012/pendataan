-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Nov 2025 pada 14.19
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
-- Database: `db_pendataan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '54321'),
(4, 'farras', '12345');

-- --------------------------------------------------------

--
-- Struktur dari tabel `petugas`
--

CREATE TABLE `petugas` (
  `id` int(11) NOT NULL,
  `pt` varchar(100) DEFAULT NULL,
  `pppmi` varchar(100) DEFAULT NULL,
  `prcpmi` varchar(100) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `nomor_surat_tugas` varchar(100) DEFAULT NULL,
  `nomor_surat_kuasa` varchar(100) DEFAULT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `pemberi_tugas_kuasa` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `petugas`
--

INSERT INTO `petugas` (`id`, `pt`, `pppmi`, `prcpmi`, `jabatan`, `nomor_surat_tugas`, `nomor_surat_kuasa`, `tanggal_surat`, `pemberi_tugas_kuasa`) VALUES
(2, 'PT Gemilang Abadi Jaya', 'PPPMI Cemerlang', 'PRCPMI Karya Mandiri', 'Petugas Rekrutmen', 'ST-002/2025', 'SK-002/2025', '2025-02-05', 'Manajer HRD'),
(3, 'PT Cipta Karya', 'PPPMI Bina Insan', 'PRCPMI Sukses Global', 'Supervisor', 'ST-003/2025', 'SK-003/2025', '2025-03-20', 'Kepala Divisi'),
(4, 'PT Nusantara Jaya', 'PPPMI Prima Mandiri', 'PRCPMI Sentosa', 'Petugas Lapangan', 'ST-004/2025', 'SK-004/2025', '2025-04-15', 'Direktur Operasional'),
(5, 'PT Berkah Mandiri', 'PPPMI Cahaya Dunia', 'PRCPMI Indo Jaya', 'Petugas Rekrutmen', 'ST-005/2025', 'SK-005/2025', '2025-05-01', 'Kepala HRD'),
(6, 'PT Sejahtera Abadi', 'PPPMI Mitra Karya', 'PRCPMI Bumi Lestari', 'Asisten Koordinator', 'ST-006/2025', 'SK-006/2025', '2025-05-18', 'Manager Lapangan'),
(7, 'PT Mitra Sentosa', 'PPPMI Bumi Makmur', 'PRCPMI Kencana', 'Petugas Administrasi', 'ST-007/2025', 'SK-007/2025', '2025-06-25', 'Direktur Personalia'),
(8, 'PT Cemerlang Bersatu', 'PPPMI Maju Terus', 'PRCPMI Global Prima', 'Petugas Data', 'ST-008/2025', 'SK-008/2025', '2025-07-12', 'Supervisor HRD'),
(9, 'PT Amanah Jaya', 'PPPMI Dunia Satu', 'PRCPMI Cahaya Bangsa', 'Petugas Verifikasi', 'ST-009/2025', 'SK-009/2025', '2025-08-02', 'Manajer Operasional'),
(10, 'PT Mega Utama', 'PPPMI Sinergi Abadi', 'PRCPMI Makmur Sentosa', 'Koordinator Wilayah', 'ST-010/2025', 'SK-010/2025', '2025-09-10', 'Direktur HRD');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `petugas`
--
ALTER TABLE `petugas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
