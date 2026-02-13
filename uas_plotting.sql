-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Feb 2026 pada 15.41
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
-- Database: `uas_plotting`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `beban_mengajar`
--

CREATE TABLE `beban_mengajar` (
  `id_beban` int(11) NOT NULL,
  `id_dosen` int(11) DEFAULT NULL,
  `total_sks` int(11) DEFAULT NULL,
  `id_ta` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dosen`
--

CREATE TABLE `dosen` (
  `id_dosen` int(11) NOT NULL,
  `nidn` varchar(20) DEFAULT NULL,
  `nama_dosen` varchar(100) DEFAULT NULL,
  `gelar` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `status` enum('Tetap','Tidak Tetap') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `dosen`
--

INSERT INTO `dosen` (`id_dosen`, `nidn`, `nama_dosen`, `gelar`, `email`, `no_hp`, `status`, `created_at`) VALUES
(1, '02421', 'Nasril', 'S.Kom., M.M.', 'nasril@minara.ac.id', '081299990001', 'Tetap', '2026-02-03 08:20:23'),
(4, '1003', 'Ahmad Subarjo', 'M.Kom', 'subarjo@minara.ac.id', '081200001003', 'Tetap', '2026-02-03 08:20:23'),
(5, '1004', 'Siti Aminah', 'M.Cs', 'siti@minara.ac.id', '081200001004', 'Tidak Tetap', '2026-02-03 08:20:23'),
(6, '1005', 'Budi Santoso', 'S.T., M.T.', 'budi@minara.ac.id', '081200001005', 'Tetap', '2026-02-03 08:20:23'),
(7, '1006', 'Citra Kirana', 'M.Sn', 'citra@minara.ac.id', '081200001006', 'Tidak Tetap', '2026-02-03 08:20:23'),
(8, '1007', 'Doni Pratama', 'M.Eng', 'doni@minara.ac.id', '081200001007', 'Tetap', '2026-02-03 08:20:23'),
(9, '1008', 'Eka Saputra', 'M.Kom', 'eka@minara.ac.id', '081200001008', 'Tetap', '2026-02-03 08:20:23'),
(10, '1009', 'Fani Rahmawati', 'M.Pd', 'fani@minara.ac.id', '081200001009', 'Tidak Tetap', '2026-02-03 08:20:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal`
--

CREATE TABLE `jadwal` (
  `id_jadwal` int(11) NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `id_ruang` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal`
--

INSERT INTO `jadwal` (`id_jadwal`, `hari`, `jam_mulai`, `jam_selesai`, `id_ruang`) VALUES
(1, 'Kamis', '13:00:00', '16:40:00', 3),
(2, 'Senin', '08:00:00', '10:30:00', 3),
(3, 'Senin', '10:30:00', '13:00:00', 1),
(4, 'Selasa', '09:00:00', '11:30:00', 4),
(5, 'Selasa', '13:00:00', '15:30:00', 1),
(6, 'Rabu', '08:00:00', '10:00:00', 5),
(7, 'Rabu', '10:00:00', '12:00:00', 5),
(8, 'Kamis', '08:00:00', '11:00:00', 2),
(9, 'Kamis', '13:00:00', '15:00:00', 6),
(10, 'Jumat', '08:00:00', '10:00:00', 3),
(11, 'Jumat', '13:30:00', '16:00:00', 4),
(12, 'Senin', '13:00:00', '16:40:00', 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int(11) NOT NULL,
  `nama_kelas` varchar(20) DEFAULT NULL,
  `id_prodi` int(11) DEFAULT NULL,
  `angkatan` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`, `id_prodi`, `angkatan`) VALUES
(1, 'TI-23-A', 1, '2023'),
(2, 'TI-23-B', 1, '2023'),
(3, 'SI-24-Pg', 2, '2024'),
(4, 'KA-22-Sore', 3, '2022'),
(5, 'BD-25-A', 4, '2025');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lokasi_mengajar`
--

CREATE TABLE `lokasi_mengajar` (
  `id_lokasi` int(11) NOT NULL,
  `nama_lokasi` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `lokasi_mengajar`
--

INSERT INTO `lokasi_mengajar` (`id_lokasi`, `nama_lokasi`, `alamat`, `keterangan`) VALUES
(1, 'Gedung A (Rektorat)', 'Jl. Minara Utama No. 1', 'Lantai 2 & 3'),
(2, 'Gedung B (Laboratorium)', 'Jl. Minara Utama No. 2', 'Lab Komputer'),
(3, 'Gedung C (Fakultas)', 'Jl. Minara Selatan', 'Ruang Teori');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mata_kuliah`
--

CREATE TABLE `mata_kuliah` (
  `id_mk` int(11) NOT NULL,
  `kode_mk` varchar(20) DEFAULT NULL,
  `nama_mk` varchar(100) DEFAULT NULL,
  `sks` int(11) DEFAULT NULL,
  `semester` int(11) DEFAULT NULL,
  `jenis` enum('Wajib','Pilihan') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mata_kuliah`
--

INSERT INTO `mata_kuliah` (`id_mk`, `kode_mk`, `nama_mk`, `sks`, `semester`, `jenis`) VALUES
(1, 'MK001', 'Pemrograman Web Native', 4, 3, 'Wajib'),
(2, 'MK002', 'Basis Data Dasar', 3, 2, 'Wajib'),
(3, 'MK003', 'Algoritma Pemrograman', 4, 1, 'Wajib'),
(4, 'MK004', 'Jaringan Komputer', 3, 3, 'Wajib'),
(5, 'MK005', 'Kecerdasan Buatan', 3, 5, 'Pilihan'),
(6, 'MK006', 'Etika Profesi', 2, 6, 'Wajib'),
(7, 'MK007', 'Mobile Development', 4, 5, 'Pilihan'),
(8, 'MK008', 'Sistem Operasi', 3, 2, 'Wajib'),
(9, 'MK009', 'Statistika Probabilitas', 3, 4, 'Wajib'),
(10, 'MK010', 'UI/UX Design', 3, 4, 'Pilihan'),
(11, 'MK011', 'Proyek Aplikasi Dasar', 4, 2, 'Wajib');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengampu`
--

CREATE TABLE `pengampu` (
  `id_pengampu` int(11) NOT NULL,
  `id_dosen` int(11) DEFAULT NULL,
  `id_mk` int(11) DEFAULT NULL,
  `id_kelas` int(11) DEFAULT NULL,
  `id_ta` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengampu`
--

INSERT INTO `pengampu` (`id_pengampu`, `id_dosen`, `id_mk`, `id_kelas`, `id_ta`) VALUES
(1, 1, 1, 1, 2),
(2, 1, 7, 2, 2),
(3, 1, 11, 3, 2),
(6, 4, 2, 3, 2),
(7, 5, 6, 1, 2),
(8, 6, 4, 1, 2),
(9, 7, 10, 5, 2),
(10, 8, 8, 3, 2),
(11, 9, 9, 4, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `ploting_mengajar`
--

CREATE TABLE `ploting_mengajar` (
  `id_ploting` int(11) NOT NULL,
  `id_pengampu` int(11) DEFAULT NULL,
  `id_jadwal` int(11) DEFAULT NULL,
  `status` enum('Disetujui','Menunggu','Ditolak') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ploting_mengajar`
--

INSERT INTO `ploting_mengajar` (`id_ploting`, `id_pengampu`, `id_jadwal`, `status`) VALUES
(1, 1, 1, 'Disetujui'),
(2, 2, 12, 'Disetujui'),
(3, 3, 9, 'Disetujui'),
(6, 6, 3, 'Disetujui'),
(7, 7, 6, 'Disetujui'),
(8, 8, 5, 'Disetujui'),
(9, 9, 11, 'Disetujui'),
(10, 10, 7, 'Disetujui'),
(11, 11, 10, 'Disetujui');

-- --------------------------------------------------------

--
-- Struktur dari tabel `program_studi`
--

CREATE TABLE `program_studi` (
  `id_prodi` int(11) NOT NULL,
  `kode_prodi` varchar(20) DEFAULT NULL,
  `nama_prodi` varchar(100) DEFAULT NULL,
  `jenjang` enum('D3','S1','S2') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `program_studi`
--

INSERT INTO `program_studi` (`id_prodi`, `kode_prodi`, `nama_prodi`, `jenjang`) VALUES
(1, 'TI', 'Teknik Informatika', 'S1'),
(2, 'SI', 'Sistem Informasi', 'S1'),
(3, 'KA', 'Komputerisasi Akuntansi', 'D3'),
(4, 'BD', 'Bisnis Digital', 'S1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ruang_kelas`
--

CREATE TABLE `ruang_kelas` (
  `id_ruang` int(11) NOT NULL,
  `nama_ruang` varchar(50) DEFAULT NULL,
  `kapasitas` int(11) DEFAULT NULL,
  `id_lokasi` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ruang_kelas`
--

INSERT INTO `ruang_kelas` (`id_ruang`, `nama_ruang`, `kapasitas`, `id_lokasi`) VALUES
(1, 'R.A201', 40, 1),
(2, 'R.A202', 40, 1),
(3, 'Lab.Kom 1', 30, 2),
(4, 'Lab.Kom 2', 30, 2),
(5, 'R.C101', 50, 3),
(6, 'R.C102', 50, 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tahun_akademik`
--

CREATE TABLE `tahun_akademik` (
  `id_ta` int(11) NOT NULL,
  `tahun` varchar(9) DEFAULT NULL,
  `semester` enum('Ganjil','Genap') DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tahun_akademik`
--

INSERT INTO `tahun_akademik` (`id_ta`, `tahun`, `semester`, `status`) VALUES
(1, '2024/2025', 'Genap', 'Nonaktif'),
(2, '2025/2026', 'Ganjil', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('Admin','Akademik','Dosen') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `role`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'Admin'),
(2, '02421', '91137ef5d356918d6b2cec4f395d7a28', 'Dosen'),
(5, '1003', 'aa68c75c4a77c87f97fb686b2f068676', 'Dosen'),
(6, '1004', 'fed33392d3a48aa149a87a38b875ba4a', 'Dosen'),
(7, '1005', '2387337ba1e0b0249ba90f55b2ba2521', 'Dosen'),
(8, '1006', '9246444d94f081e3549803b928260f56', 'Dosen'),
(9, '1007', 'd7322ed717dedf1eb4e6e52a37ea7bcd', 'Dosen'),
(10, '1008', '1587965fb4d4b5afe8428a4a024feb0d', 'Dosen'),
(11, '1009', '31b3b31a1c2f8a370206f111127c0dbd', 'Dosen');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `beban_mengajar`
--
ALTER TABLE `beban_mengajar`
  ADD PRIMARY KEY (`id_beban`),
  ADD KEY `id_dosen` (`id_dosen`),
  ADD KEY `id_ta` (`id_ta`);

--
-- Indeks untuk tabel `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`id_dosen`),
  ADD UNIQUE KEY `nidn` (`nidn`);

--
-- Indeks untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_ruang` (`id_ruang`);

--
-- Indeks untuk tabel `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`),
  ADD KEY `id_prodi` (`id_prodi`);

--
-- Indeks untuk tabel `lokasi_mengajar`
--
ALTER TABLE `lokasi_mengajar`
  ADD PRIMARY KEY (`id_lokasi`);

--
-- Indeks untuk tabel `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  ADD PRIMARY KEY (`id_mk`),
  ADD UNIQUE KEY `kode_mk` (`kode_mk`);

--
-- Indeks untuk tabel `pengampu`
--
ALTER TABLE `pengampu`
  ADD PRIMARY KEY (`id_pengampu`),
  ADD KEY `id_dosen` (`id_dosen`),
  ADD KEY `id_mk` (`id_mk`),
  ADD KEY `id_kelas` (`id_kelas`),
  ADD KEY `id_ta` (`id_ta`);

--
-- Indeks untuk tabel `ploting_mengajar`
--
ALTER TABLE `ploting_mengajar`
  ADD PRIMARY KEY (`id_ploting`),
  ADD KEY `id_pengampu` (`id_pengampu`),
  ADD KEY `id_jadwal` (`id_jadwal`);

--
-- Indeks untuk tabel `program_studi`
--
ALTER TABLE `program_studi`
  ADD PRIMARY KEY (`id_prodi`);

--
-- Indeks untuk tabel `ruang_kelas`
--
ALTER TABLE `ruang_kelas`
  ADD PRIMARY KEY (`id_ruang`),
  ADD KEY `id_lokasi` (`id_lokasi`);

--
-- Indeks untuk tabel `tahun_akademik`
--
ALTER TABLE `tahun_akademik`
  ADD PRIMARY KEY (`id_ta`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `beban_mengajar`
--
ALTER TABLE `beban_mengajar`
  MODIFY `id_beban` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `dosen`
--
ALTER TABLE `dosen`
  MODIFY `id_dosen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `lokasi_mengajar`
--
ALTER TABLE `lokasi_mengajar`
  MODIFY `id_lokasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  MODIFY `id_mk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `pengampu`
--
ALTER TABLE `pengampu`
  MODIFY `id_pengampu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `ploting_mengajar`
--
ALTER TABLE `ploting_mengajar`
  MODIFY `id_ploting` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `program_studi`
--
ALTER TABLE `program_studi`
  MODIFY `id_prodi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `ruang_kelas`
--
ALTER TABLE `ruang_kelas`
  MODIFY `id_ruang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `tahun_akademik`
--
ALTER TABLE `tahun_akademik`
  MODIFY `id_ta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `beban_mengajar`
--
ALTER TABLE `beban_mengajar`
  ADD CONSTRAINT `beban_mengajar_ibfk_1` FOREIGN KEY (`id_dosen`) REFERENCES `dosen` (`id_dosen`),
  ADD CONSTRAINT `beban_mengajar_ibfk_2` FOREIGN KEY (`id_ta`) REFERENCES `tahun_akademik` (`id_ta`);

--
-- Ketidakleluasaan untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_ibfk_1` FOREIGN KEY (`id_ruang`) REFERENCES `ruang_kelas` (`id_ruang`);

--
-- Ketidakleluasaan untuk tabel `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `kelas_ibfk_1` FOREIGN KEY (`id_prodi`) REFERENCES `program_studi` (`id_prodi`);

--
-- Ketidakleluasaan untuk tabel `pengampu`
--
ALTER TABLE `pengampu`
  ADD CONSTRAINT `pengampu_ibfk_1` FOREIGN KEY (`id_dosen`) REFERENCES `dosen` (`id_dosen`),
  ADD CONSTRAINT `pengampu_ibfk_2` FOREIGN KEY (`id_mk`) REFERENCES `mata_kuliah` (`id_mk`),
  ADD CONSTRAINT `pengampu_ibfk_3` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`),
  ADD CONSTRAINT `pengampu_ibfk_4` FOREIGN KEY (`id_ta`) REFERENCES `tahun_akademik` (`id_ta`);

--
-- Ketidakleluasaan untuk tabel `ploting_mengajar`
--
ALTER TABLE `ploting_mengajar`
  ADD CONSTRAINT `ploting_mengajar_ibfk_1` FOREIGN KEY (`id_pengampu`) REFERENCES `pengampu` (`id_pengampu`),
  ADD CONSTRAINT `ploting_mengajar_ibfk_2` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal` (`id_jadwal`);

--
-- Ketidakleluasaan untuk tabel `ruang_kelas`
--
ALTER TABLE `ruang_kelas`
  ADD CONSTRAINT `ruang_kelas_ibfk_1` FOREIGN KEY (`id_lokasi`) REFERENCES `lokasi_mengajar` (`id_lokasi`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
