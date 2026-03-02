-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Feb 2026 pada 08.29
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
-- Database: `sipegabps`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `aturan_penilaian`
--

CREATE TABLE `aturan_penilaian` (
  `idAturan` int(11) NOT NULL,
  `idSubKategori` int(11) NOT NULL,
  `aturan` text NOT NULL,
  `nilai` decimal(15,2) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `aturan_penilaian`
--

INSERT INTO `aturan_penilaian` (`idAturan`, `idSubKategori`, `aturan`, `nilai`, `keterangan`) VALUES
(9, 2, 'kjk >= 3', -1.00, 'kekurangan  jam kerja'),
(10, 3, 'tmgo > 0 and <= 1', -1.00, 'keterlambatan 0 - 1 Jam dikurangi 1 poin'),
(11, 3, 'tmgo > 1 && <= 2 ', -2.00, 'korupsi waktu lebih dari 1 jam sampe  2 jam'),
(12, 3, 'tmgo > 2 and <= 3', -3.00, 'korupsi waktu lebih dari 2 jam - 3 jam'),
(13, 3, 'tmgo > 3 and <= 4', -4.00, 'korupsi waktu lebih dari 3 jam -  4 jam'),
(14, 3, 'tmgo > 4 and <= 5', -5.00, 'korupsi waktu lebih dari 4 jam -5 jam'),
(15, 3, 'tmgo > 5', -10.00, 'korupsi waktu lebih dari 5 jam'),
(16, 4, 'TK = 1', -2.00, 'tanpa keterangan 1 kali'),
(17, 4, 'tk = 2', -4.00, 'Tanpa keterangan 2 kali'),
(18, 4, 'tk = 3', -6.00, 'Tanpa keterangan 3 kali'),
(19, 4, 'tk = 4', -8.00, 'Tanpa keterangan 4 kali'),
(20, 4, 'tk >= 5', -10.00, 'Tanpa keterangan lebih dari 10'),
(21, 6, 'pskp = 1', 0.00, 'pengiriman SKP tepat waktu'),
(22, 6, 'pskp = 2', -1.00, 'Pengiriman SKP terlambat');

-- --------------------------------------------------------

--
-- Struktur dari tabel `employee_of_quarter`
--

CREATE TABLE `employee_of_quarter` (
  `idQuarter` int(11) NOT NULL,
  `idPegawai` int(11) NOT NULL,
  `tahun` smallint(6) NOT NULL,
  `triwulan` tinyint(4) NOT NULL,
  `nilai` decimal(15,2) NOT NULL,
  `jenisFungsional` int(11) NOT NULL,
  `ditetapkanOleh` varchar(30) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `employee_of_quarter`
--

INSERT INTO `employee_of_quarter` (`idQuarter`, `idPegawai`, `tahun`, `triwulan`, `nilai`, `jenisFungsional`, `ditetapkanOleh`, `created_at`) VALUES
(28, 7, 2026, 1, 39.00, 1, 'pimpinan', '2026-02-10 04:00:05'),
(29, 4, 2026, 1, 84.00, 0, 'pimpinan', '2026-02-10 04:00:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `employee_of_year`
--

CREATE TABLE `employee_of_year` (
  `idEOY` int(11) NOT NULL,
  `idPegawai` int(11) NOT NULL,
  `tahun` smallint(6) NOT NULL,
  `nilai` decimal(15,2) NOT NULL,
  `ditetapkanOleh` varchar(30) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `employee_of_year`
--

INSERT INTO `employee_of_year` (`idEOY`, `idPegawai`, `tahun`, `nilai`, `ditetapkanOleh`, `created_at`) VALUES
(7, 4, 2026, 21.00, 'pimpinan', '2026-02-10 05:14:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jabatan`
--

CREATE TABLE `jabatan` (
  `idJabatan` int(11) NOT NULL,
  `namaJabatan` varchar(100) NOT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jabatan`
--

INSERT INTO `jabatan` (`idJabatan`, `namaJabatan`, `status`, `created_at`) VALUES
(1, 'abccccccccc', 0, '2026-01-14 00:54:20'),
(5, 'adsfasdf', 1, '2026-01-14 07:11:29'),
(6, 'fcsdcfsd', 1, '2026-01-15 01:45:16'),
(7, 'sacfasdc', 1, '2026-01-15 01:45:24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategoripenilaian`
--

CREATE TABLE `kategoripenilaian` (
  `idKategori` int(11) NOT NULL,
  `kode` varchar(20) DEFAULT NULL,
  `namaKategori` varchar(100) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategoripenilaian`
--

INSERT INTO `kategoripenilaian` (`idKategori`, `kode`, `namaKategori`, `status`) VALUES
(1, 'BRK', 'BerAkhlak', 1),
(2, 'KDS', 'Kedisiplinan', 1),
(4, 'OPK', 'Output Kegiatan', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilaipenilaian`
--

CREATE TABLE `nilaipenilaian` (
  `idNilai` int(11) NOT NULL,
  `idPegawai` int(11) NOT NULL,
  `idSubKategori` int(11) NOT NULL,
  `bulan` tinyint(4) NOT NULL,
  `tahun` smallint(6) NOT NULL,
  `nilaiInput` decimal(15,2) NOT NULL,
  `nilaiPotongan` decimal(15,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `nilaipenilaian`
--

INSERT INTO `nilaipenilaian` (`idNilai`, `idPegawai`, `idSubKategori`, `bulan`, `tahun`, `nilaiInput`, `nilaiPotongan`, `created_at`) VALUES
(201, 10, 2, 2, 2026, 3.00, 1.00, '2026-01-28 07:25:56'),
(202, 10, 3, 2, 2026, 1.00, 1.00, '2026-01-28 07:25:56'),
(203, 10, 4, 2, 2026, 0.00, 0.00, '2026-01-28 07:25:56'),
(204, 10, 6, 2, 2026, 1.00, 0.00, '2026-01-28 07:25:56'),
(209, 4, 2, 2, 2026, 0.00, 0.00, '2026-01-28 07:26:41'),
(210, 4, 3, 2, 2026, 1.00, 1.00, '2026-01-28 07:26:41'),
(211, 4, 4, 2, 2026, 0.00, 0.00, '2026-01-28 07:26:41'),
(212, 4, 6, 2, 2026, 0.00, 0.00, '2026-01-28 07:26:41'),
(230, 4, 7, 1, 2026, 70.00, 0.00, '2026-01-29 23:53:30'),
(231, 4, 8, 1, 2026, 80.00, 0.00, '2026-01-29 23:53:30'),
(232, 4, 9, 1, 2026, 90.00, 0.00, '2026-01-29 23:53:30'),
(233, 6, 7, 1, 2026, 90.00, 0.00, '2026-01-30 00:02:26'),
(234, 6, 8, 1, 2026, 80.00, 0.00, '2026-01-30 00:02:26'),
(235, 6, 9, 1, 2026, 99.00, 0.00, '2026-01-30 00:02:26'),
(236, 10, 7, 1, 2026, 91.00, 0.00, '2026-01-30 00:02:52'),
(237, 10, 8, 1, 2026, 93.00, 0.00, '2026-01-30 00:02:52'),
(238, 10, 9, 1, 2026, 83.00, 0.00, '2026-01-30 00:02:52'),
(239, 16, 7, 1, 2026, 99.00, 0.00, '2026-01-30 02:19:33'),
(240, 16, 8, 1, 2026, 77.00, 0.00, '2026-01-30 02:19:33'),
(241, 16, 9, 1, 2026, 88.00, 0.00, '2026-01-30 02:19:33'),
(242, 14, 7, 1, 2026, 1.00, 0.00, '2026-01-30 02:19:56'),
(243, 14, 8, 1, 2026, 45.00, 0.00, '2026-01-30 02:19:56'),
(244, 14, 9, 1, 2026, 90.00, 0.00, '2026-01-30 02:19:56'),
(245, 7, 7, 1, 2026, 23.00, 0.00, '2026-01-30 03:13:55'),
(246, 7, 8, 1, 2026, 44.00, 0.00, '2026-01-30 03:13:55'),
(247, 7, 9, 1, 2026, 11.00, 0.00, '2026-01-30 03:13:55'),
(256, 10, 2, 1, 2026, 3.00, 1.00, '2026-01-30 06:03:49'),
(257, 10, 3, 1, 2026, 1.00, 1.00, '2026-01-30 06:03:49'),
(258, 10, 4, 1, 2026, 1.00, 2.00, '2026-01-30 06:03:49'),
(259, 10, 6, 1, 2026, 2.00, 1.00, '2026-01-30 06:03:49'),
(260, 6, 2, 1, 2026, 3.00, 1.00, '2026-01-30 08:04:34'),
(261, 6, 3, 1, 2026, 1.00, 1.00, '2026-01-30 08:04:34'),
(262, 6, 4, 1, 2026, 1.00, 2.00, '2026-01-30 08:04:34'),
(263, 6, 6, 1, 2026, 1.00, 0.00, '2026-01-30 08:04:34'),
(264, 4, 10, 2, 2026, 100.00, 0.00, '2026-02-02 00:34:20'),
(265, 4, 11, 2, 2026, 99.00, 0.00, '2026-02-02 00:34:20'),
(266, 4, 12, 2, 2026, 70.00, 0.00, '2026-02-02 00:34:20'),
(267, 4, 13, 2, 2026, 80.00, 0.00, '2026-02-02 00:34:20'),
(268, 4, 14, 2, 2026, 50.00, 0.00, '2026-02-02 00:34:20'),
(269, 4, 15, 2, 2026, 70.00, 0.00, '2026-02-02 00:34:20'),
(270, 4, 16, 2, 2026, 50.00, 0.00, '2026-02-02 00:34:20'),
(271, 6, 10, 2, 2026, 99.00, 0.00, '2026-02-02 00:47:13'),
(272, 6, 11, 2, 2026, 80.00, 0.00, '2026-02-02 00:47:13'),
(273, 6, 12, 2, 2026, 80.00, 0.00, '2026-02-02 00:47:13'),
(274, 6, 13, 2, 2026, 99.00, 0.00, '2026-02-02 00:47:13'),
(275, 6, 14, 2, 2026, 80.00, 0.00, '2026-02-02 00:47:13'),
(276, 6, 15, 2, 2026, 99.00, 0.00, '2026-02-02 00:47:13'),
(277, 6, 16, 2, 2026, 80.00, 0.00, '2026-02-02 00:47:13'),
(294, 7, 10, 2, 2026, 99.00, 0.00, '2026-02-02 01:04:33'),
(295, 7, 11, 2, 2026, 80.00, 0.00, '2026-02-02 01:04:33'),
(296, 7, 12, 2, 2026, 70.00, 0.00, '2026-02-02 01:04:33'),
(297, 7, 13, 2, 2026, 70.00, 0.00, '2026-02-02 01:04:33'),
(298, 7, 14, 2, 2026, 80.00, 0.00, '2026-02-02 01:04:33'),
(299, 7, 15, 2, 2026, 99.00, 0.00, '2026-02-02 01:04:33'),
(300, 7, 16, 2, 2026, 99.00, 0.00, '2026-02-02 01:04:33'),
(301, 4, 10, 1, 2026, 100.00, 0.00, '2026-02-02 06:06:16'),
(302, 4, 11, 1, 2026, 99.00, 0.00, '2026-02-02 06:06:16'),
(303, 4, 12, 1, 2026, 80.00, 0.00, '2026-02-02 06:06:16'),
(304, 4, 13, 1, 2026, 99.00, 0.00, '2026-02-02 06:06:16'),
(305, 4, 14, 1, 2026, 80.00, 0.00, '2026-02-02 06:06:16'),
(306, 4, 15, 1, 2026, 80.00, 0.00, '2026-02-02 06:06:16'),
(307, 4, 16, 1, 2026, 70.00, 0.00, '2026-02-02 06:06:16'),
(308, 6, 10, 1, 2026, 100.00, 0.00, '2026-02-02 06:21:17'),
(309, 6, 11, 1, 2026, 99.00, 0.00, '2026-02-02 06:21:17'),
(310, 6, 12, 1, 2026, 80.00, 0.00, '2026-02-02 06:21:17'),
(311, 6, 13, 1, 2026, 80.00, 0.00, '2026-02-02 06:21:17'),
(312, 6, 14, 1, 2026, 99.00, 0.00, '2026-02-02 06:21:17'),
(313, 6, 15, 1, 2026, 80.00, 0.00, '2026-02-02 06:21:17'),
(314, 6, 16, 1, 2026, 70.00, 0.00, '2026-02-02 06:21:17'),
(315, 10, 10, 1, 2026, 80.00, 0.00, '2026-02-02 06:22:24'),
(316, 10, 11, 1, 2026, 99.00, 0.00, '2026-02-02 06:22:24'),
(317, 10, 12, 1, 2026, 70.00, 0.00, '2026-02-02 06:22:24'),
(318, 10, 13, 1, 2026, 50.00, 0.00, '2026-02-02 06:22:24'),
(319, 10, 14, 1, 2026, 70.00, 0.00, '2026-02-02 06:22:24'),
(320, 10, 15, 1, 2026, 80.00, 0.00, '2026-02-02 06:22:24'),
(321, 10, 16, 1, 2026, 99.00, 0.00, '2026-02-02 06:22:24'),
(322, 16, 10, 1, 2026, 99.00, 0.00, '2026-02-02 06:23:29'),
(323, 16, 11, 1, 2026, 50.00, 0.00, '2026-02-02 06:23:30'),
(324, 16, 12, 1, 2026, 70.00, 0.00, '2026-02-02 06:23:30'),
(325, 16, 13, 1, 2026, 80.00, 0.00, '2026-02-02 06:23:30'),
(326, 16, 14, 1, 2026, 70.00, 0.00, '2026-02-02 06:23:30'),
(327, 16, 15, 1, 2026, 70.00, 0.00, '2026-02-02 06:23:30'),
(328, 16, 16, 1, 2026, 50.00, 0.00, '2026-02-02 06:23:30'),
(329, 16, 2, 1, 2026, 3.00, 1.00, '2026-02-02 06:24:03'),
(330, 16, 3, 1, 2026, 1.00, 1.00, '2026-02-02 06:24:03'),
(331, 16, 4, 1, 2026, 2.00, 4.00, '2026-02-02 06:24:03'),
(332, 16, 6, 1, 2026, 1.00, 0.00, '2026-02-02 06:24:03'),
(333, 10, 10, 2, 2026, 99.00, 0.00, '2026-02-02 07:53:09'),
(334, 10, 11, 2, 2026, 80.00, 0.00, '2026-02-02 07:53:09'),
(335, 10, 12, 2, 2026, 80.00, 0.00, '2026-02-02 07:53:09'),
(336, 10, 13, 2, 2026, 99.00, 0.00, '2026-02-02 07:53:09'),
(337, 10, 14, 2, 2026, 80.00, 0.00, '2026-02-02 07:53:09'),
(338, 10, 15, 2, 2026, 99.00, 0.00, '2026-02-02 07:53:09'),
(339, 10, 16, 2, 2026, 80.00, 0.00, '2026-02-02 07:53:09'),
(340, 10, 7, 2, 2026, 90.00, 0.00, '2026-02-02 07:54:14'),
(341, 10, 8, 2, 2026, 80.00, 0.00, '2026-02-02 07:54:14'),
(342, 10, 9, 2, 2026, 70.00, 0.00, '2026-02-02 07:54:14'),
(343, 6, 7, 2, 2026, 70.00, 0.00, '2026-02-03 00:01:39'),
(344, 6, 8, 2, 2026, 90.00, 0.00, '2026-02-03 00:01:39'),
(345, 6, 9, 2, 2026, 80.00, 0.00, '2026-02-03 00:01:39'),
(350, 6, 2, 2, 2026, 3.00, 1.00, '2026-02-03 00:11:57'),
(351, 6, 3, 2, 2026, 1.00, 1.00, '2026-02-03 00:11:57'),
(352, 6, 4, 2, 2026, 0.00, 0.00, '2026-02-03 00:11:57'),
(353, 6, 6, 2, 2026, 1.00, 0.00, '2026-02-03 00:11:57'),
(354, 7, 2, 2, 2026, 0.00, 0.00, '2026-02-03 03:07:09'),
(355, 7, 3, 2, 2026, 0.00, 0.00, '2026-02-03 03:07:09'),
(356, 7, 4, 2, 2026, 0.00, 0.00, '2026-02-03 03:07:09'),
(357, 7, 6, 2, 2026, 1.00, 0.00, '2026-02-03 03:07:09'),
(358, 4, 2, 3, 2026, 0.00, 0.00, '2026-02-03 03:59:53'),
(359, 4, 3, 3, 2026, 1.00, 1.00, '2026-02-03 03:59:53'),
(360, 4, 4, 3, 2026, 2.00, 4.00, '2026-02-03 03:59:53'),
(361, 4, 6, 3, 2026, 1.00, 0.00, '2026-02-03 03:59:53'),
(362, 4, 7, 3, 2026, 90.00, 0.00, '2026-02-03 04:00:42'),
(363, 4, 8, 3, 2026, 80.00, 0.00, '2026-02-03 04:00:42'),
(364, 4, 9, 3, 2026, 70.00, 0.00, '2026-02-03 04:00:42'),
(365, 4, 10, 3, 2026, 99.00, 0.00, '2026-02-03 04:01:17'),
(366, 4, 11, 3, 2026, 80.00, 0.00, '2026-02-03 04:01:17'),
(367, 4, 12, 3, 2026, 70.00, 0.00, '2026-02-03 04:01:17'),
(368, 4, 13, 3, 2026, 99.00, 0.00, '2026-02-03 04:01:17'),
(369, 4, 14, 3, 2026, 80.00, 0.00, '2026-02-03 04:01:17'),
(370, 4, 15, 3, 2026, 80.00, 0.00, '2026-02-03 04:01:17'),
(371, 4, 16, 3, 2026, 70.00, 0.00, '2026-02-03 04:01:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pegawai`
--

CREATE TABLE `pegawai` (
  `idPegawai` int(11) NOT NULL,
  `idJabatan` int(11) NOT NULL,
  `nip` varchar(50) NOT NULL,
  `namaPegawai` varchar(100) NOT NULL,
  `sampul` varchar(100) NOT NULL,
  `golongan` varchar(100) NOT NULL,
  `jenisFungsional` varchar(50) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pegawai`
--

INSERT INTO `pegawai` (`idPegawai`, `idJabatan`, `nip`, `namaPegawai`, `sampul`, `golongan`, `jenisFungsional`, `status`) VALUES
(4, 6, '0000', 'astrid yayu sri mulyani', '1770693775_cb660a7737099f36732e.png', 'sd', '0', 1),
(6, 5, '0001', 'angga', '1770693788_a7c279e15cba64ed33fa.png', '6', '1', 1),
(7, 6, '0002', 'Uny', '1770769330_5fa2b5168bf60ad6d64d.png', '4', '1', 1),
(8, 6, '0003', 'Liaa', '1770694950_722b6648241bc3fcb996.png', '3', '1', 1),
(12, 5, '34565', 'safcadsc', '1770693877_b6b3f2f5f272e3766dc2.png', '3', '1', 1),
(13, 1, '89890', 'sdvsdfvf', '1770693892_bae41a57c490a4105949.png', '45', '1', 1),
(15, 5, '767756', 'fdsfds', '1770693910_75239fb91ed2b7ac0aa3.png', '1', '1', 1),
(16, 1, '56743', 'csdcvsd', '1770693925_386a4d226807891fb2f6.png', '4', '0', 1),
(17, 1, '999', 'naaa', '1770693862_5023dd9b2d335f0b97ac.png', '2', '1', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekapbulan`
--

CREATE TABLE `rekapbulan` (
  `idBulanan` int(11) NOT NULL,
  `idPegawai` int(11) NOT NULL,
  `tahun` int(4) NOT NULL,
  `bulan` tinyint(4) NOT NULL,
  `nilaiBulan` decimal(15,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rekapbulan`
--

INSERT INTO `rekapbulan` (`idBulanan`, `idPegawai`, `tahun`, `bulan`, `nilaiBulan`, `created_at`) VALUES
(1, 4, 2026, 2, 86.00, '2026-02-02 07:50:25'),
(2, 6, 2026, 2, 88.00, '2026-02-03 00:12:06'),
(3, 7, 2026, 2, 92.00, '2026-02-03 03:07:28'),
(4, 10, 2026, 2, 88.00, '2026-02-03 00:00:38'),
(5, 4, 2026, 1, 83.00, '2026-02-02 07:50:29'),
(6, 6, 2026, 1, 90.00, '2026-02-02 07:50:29'),
(7, 10, 2026, 1, 87.00, '2026-02-02 07:50:29'),
(8, 16, 2026, 1, 83.00, '2026-02-02 07:50:29'),
(9, 7, 2026, 1, 26.00, '2026-02-02 07:50:29'),
(10, 14, 2026, 1, 45.00, '2026-02-02 07:50:29'),
(11, 4, 2026, 3, 85.00, '2026-02-03 04:01:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekapkategoripenilaian`
--

CREATE TABLE `rekapkategoripenilaian` (
  `idRekap` int(11) NOT NULL,
  `idPegawai` int(11) NOT NULL,
  `idKategori` int(11) NOT NULL,
  `bulan` tinyint(4) DEFAULT NULL,
  `tahun` year(4) DEFAULT NULL,
  `nilaiRekap` decimal(15,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rekapkategoripenilaian`
--

INSERT INTO `rekapkategoripenilaian` (`idRekap`, `idPegawai`, `idKategori`, `bulan`, `tahun`, `nilaiRekap`, `created_at`, `updated_at`) VALUES
(57, 10, 2, 2, '2026', 98.00, '2026-01-28 07:25:56', NULL),
(59, 4, 2, 2, '2026', 99.00, '2026-01-28 07:26:41', NULL),
(65, 4, 4, 1, '2026', 80.00, '2026-01-29 23:53:30', NULL),
(66, 6, 4, 1, '2026', 89.67, '2026-01-30 00:02:26', NULL),
(67, 10, 4, 1, '2026', 89.00, '2026-01-30 00:02:52', NULL),
(71, 16, 4, 1, '2026', 88.00, '2026-01-30 02:19:33', NULL),
(72, 14, 4, 1, '2026', 45.33, '2026-01-30 02:19:56', NULL),
(73, 7, 4, 1, '2026', 26.00, '2026-01-30 03:13:55', NULL),
(76, 10, 2, 1, '2026', 95.00, '2026-01-30 06:03:49', NULL),
(77, 6, 2, 1, '2026', 96.00, '2026-01-30 08:04:34', NULL),
(78, 4, 1, 2, '2026', 74.14, '2026-02-02 00:34:20', NULL),
(79, 6, 1, 2, '2026', 88.14, '2026-02-02 00:47:13', NULL),
(84, 7, 1, 2, '2026', 85.29, '2026-02-02 01:04:33', NULL),
(85, 4, 1, 1, '2026', 86.86, '2026-02-02 06:06:16', NULL),
(86, 6, 1, 1, '2026', 86.86, '2026-02-02 06:21:17', NULL),
(87, 10, 1, 1, '2026', 78.29, '2026-02-02 06:22:24', NULL),
(88, 16, 1, 1, '2026', 69.86, '2026-02-02 06:23:30', NULL),
(89, 16, 2, 1, '2026', 94.00, '2026-02-02 06:24:03', NULL),
(90, 10, 1, 2, '2026', 88.14, '2026-02-02 07:53:09', NULL),
(91, 10, 4, 2, '2026', 80.00, '2026-02-02 07:54:14', NULL),
(92, 6, 4, 2, '2026', 80.00, '2026-02-03 00:01:39', NULL),
(94, 6, 2, 2, '2026', 98.00, '2026-02-03 00:11:57', NULL),
(95, 7, 2, 2, '2026', 100.00, '2026-02-03 03:07:09', NULL),
(96, 4, 2, 3, '2026', 95.00, '2026-02-03 03:59:53', NULL),
(97, 4, 4, 3, '2026', 80.00, '2026-02-03 04:00:42', NULL),
(98, 4, 1, 3, '2026', 82.57, '2026-02-03 04:01:17', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekaptahunan`
--

CREATE TABLE `rekaptahunan` (
  `idRekapTahunan` int(11) NOT NULL,
  `idPegawai` int(11) NOT NULL,
  `tahun` smallint(6) NOT NULL,
  `nilaiTahunan` decimal(15,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_locked` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rekaptahunan`
--

INSERT INTO `rekaptahunan` (`idRekapTahunan`, `idPegawai`, `tahun`, `nilaiTahunan`, `created_at`, `is_locked`) VALUES
(1, 4, 2026, 21.00, '2026-02-04 06:09:54', 1),
(2, 7, 2026, 9.00, '2026-02-04 06:09:54', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekaptriwulan`
--

CREATE TABLE `rekaptriwulan` (
  `idTriwulan` int(11) NOT NULL,
  `idPegawai` int(11) NOT NULL,
  `tahun` smallint(6) NOT NULL,
  `triwulan` tinyint(4) NOT NULL,
  `nilaiTriwulan` decimal(15,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_locked` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rekaptriwulan`
--

INSERT INTO `rekaptriwulan` (`idTriwulan`, `idPegawai`, `tahun`, `triwulan`, `nilaiTriwulan`, `created_at`, `is_locked`) VALUES
(10, 4, 2026, 1, 84.00, '2026-02-04 02:45:36', 1),
(11, 7, 2026, 1, 39.00, '2026-02-04 02:45:36', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `subkategori`
--

CREATE TABLE `subkategori` (
  `idSubKategori` int(11) NOT NULL,
  `idKategori` int(11) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `namaSubKategori` varchar(200) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `subkategori`
--

INSERT INTO `subkategori` (`idSubKategori`, `idKategori`, `kode`, `namaSubKategori`, `status`) VALUES
(2, 2, 'KJK', 'Kekurangan Jam Kerja', 1),
(3, 2, 'TMGO', 'Time Go', 1),
(4, 2, 'TK', 'Tanpa Keterangan', 1),
(6, 2, 'PSKP', 'Pengiriman SKP', 1),
(7, 4, 'KTN', 'Kuantitas', 1),
(8, 4, 'KTW', 'Ketepatan Waktu', 1),
(9, 4, 'KLS', 'Kualitas', 1),
(10, 1, 'BPL', 'Berorientasi Pelayanan', 1),
(11, 1, 'AKT', 'Akuntabel', 1),
(12, 1, 'KPT', 'Kompeten', 1),
(13, 1, 'HRM', 'Harmonis', 1),
(14, 1, 'LYL', 'Loyal', 1),
(15, 1, 'ADP', 'Adaktif', 1),
(16, 1, 'KLB', 'Kolaboratif', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `idUser` int(11) NOT NULL,
  `idPegawai` int(11) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`idUser`, `idPegawai`, `username`, `password`, `role`, `status`, `created_at`) VALUES
(5, 7, 'pimpinan', '$2y$10$.dA9nADtOxgAE5FAFwkia.qEGyHvIHx30BeqwZOOyP3T7tA2iwcwe', 'pimpinan', 1, '2026-02-10 01:45:08'),
(6, 8, 'pegawai2', '$2y$10$mLnuR4uzI2bkER33eKby/O3Zr6VRb8IK1/RdWYJJQwT/Ql2yNsTZu', 'pegawai', 1, '2026-02-10 01:45:39'),
(7, 4, 'admin', '$2y$10$Hs7XdjepuQZl0NIeoUtmtuLw7ic3KUPm1innaH63BwCpDj8yCVrQS', 'admin', 1, '2026-02-10 02:55:08');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `aturan_penilaian`
--
ALTER TABLE `aturan_penilaian`
  ADD PRIMARY KEY (`idAturan`);

--
-- Indeks untuk tabel `employee_of_quarter`
--
ALTER TABLE `employee_of_quarter`
  ADD PRIMARY KEY (`idQuarter`);

--
-- Indeks untuk tabel `employee_of_year`
--
ALTER TABLE `employee_of_year`
  ADD PRIMARY KEY (`idEOY`);

--
-- Indeks untuk tabel `jabatan`
--
ALTER TABLE `jabatan`
  ADD PRIMARY KEY (`idJabatan`);

--
-- Indeks untuk tabel `kategoripenilaian`
--
ALTER TABLE `kategoripenilaian`
  ADD PRIMARY KEY (`idKategori`);

--
-- Indeks untuk tabel `nilaipenilaian`
--
ALTER TABLE `nilaipenilaian`
  ADD PRIMARY KEY (`idNilai`);

--
-- Indeks untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`idPegawai`),
  ADD UNIQUE KEY `nip` (`nip`);

--
-- Indeks untuk tabel `rekapbulan`
--
ALTER TABLE `rekapbulan`
  ADD PRIMARY KEY (`idBulanan`),
  ADD UNIQUE KEY `uniq_rekap` (`idPegawai`,`bulan`,`tahun`);

--
-- Indeks untuk tabel `rekapkategoripenilaian`
--
ALTER TABLE `rekapkategoripenilaian`
  ADD PRIMARY KEY (`idRekap`),
  ADD UNIQUE KEY `unik_bulanan` (`idPegawai`,`idKategori`,`bulan`,`tahun`);

--
-- Indeks untuk tabel `rekaptahunan`
--
ALTER TABLE `rekaptahunan`
  ADD PRIMARY KEY (`idRekapTahunan`);

--
-- Indeks untuk tabel `rekaptriwulan`
--
ALTER TABLE `rekaptriwulan`
  ADD PRIMARY KEY (`idTriwulan`),
  ADD UNIQUE KEY `uniq_rekap` (`idPegawai`,`tahun`,`triwulan`);

--
-- Indeks untuk tabel `subkategori`
--
ALTER TABLE `subkategori`
  ADD PRIMARY KEY (`idSubKategori`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`idUser`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `aturan_penilaian`
--
ALTER TABLE `aturan_penilaian`
  MODIFY `idAturan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `employee_of_quarter`
--
ALTER TABLE `employee_of_quarter`
  MODIFY `idQuarter` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT untuk tabel `employee_of_year`
--
ALTER TABLE `employee_of_year`
  MODIFY `idEOY` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `jabatan`
--
ALTER TABLE `jabatan`
  MODIFY `idJabatan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `kategoripenilaian`
--
ALTER TABLE `kategoripenilaian`
  MODIFY `idKategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `nilaipenilaian`
--
ALTER TABLE `nilaipenilaian`
  MODIFY `idNilai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=372;

--
-- AUTO_INCREMENT untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `idPegawai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `rekapbulan`
--
ALTER TABLE `rekapbulan`
  MODIFY `idBulanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `rekapkategoripenilaian`
--
ALTER TABLE `rekapkategoripenilaian`
  MODIFY `idRekap` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT untuk tabel `rekaptahunan`
--
ALTER TABLE `rekaptahunan`
  MODIFY `idRekapTahunan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `rekaptriwulan`
--
ALTER TABLE `rekaptriwulan`
  MODIFY `idTriwulan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `subkategori`
--
ALTER TABLE `subkategori`
  MODIFY `idSubKategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `idUser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
