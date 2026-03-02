-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Mar 2026 pada 02.18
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
  `kategori` varchar(20) NOT NULL,
  `ditetapkanOleh` varchar(30) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `employee_of_quarter`
--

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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rekaptriwulan`
--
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
  MODIFY `idQuarter` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT untuk tabel `employee_of_year`
--
ALTER TABLE `employee_of_year`
  MODIFY `idEOY` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `jabatan`
--
ALTER TABLE `jabatan`
  MODIFY `idJabatan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `kategoripenilaian`
--
ALTER TABLE `kategoripenilaian`
  MODIFY `idKategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `nilaipenilaian`
--
ALTER TABLE `nilaipenilaian`
  MODIFY `idNilai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=392;

--
-- AUTO_INCREMENT untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `idPegawai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `rekapbulan`
--
ALTER TABLE `rekapbulan`
  MODIFY `idBulanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=163;

--
-- AUTO_INCREMENT untuk tabel `rekapkategoripenilaian`
--
ALTER TABLE `rekapkategoripenilaian`
  MODIFY `idRekap` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT untuk tabel `rekaptahunan`
--
ALTER TABLE `rekaptahunan`
  MODIFY `idRekapTahunan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `rekaptriwulan`
--
ALTER TABLE `rekaptriwulan`
  MODIFY `idTriwulan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `subkategori`
--
ALTER TABLE `subkategori`
  MODIFY `idSubKategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `idUser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
