-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Des 2021 pada 10.06
-- Versi server: 10.4.20-MariaDB
-- Versi PHP: 7.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `syahbandar`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_tangkap`
--

CREATE TABLE `hasil_tangkap` (
  `id_hasil` int(100) NOT NULL,
  `id_kapal` int(100) NOT NULL,
  `id_in` int(100) NOT NULL,
  `jenis_ikan` varchar(100) NOT NULL,
  `volume_timbang` int(100) DEFAULT NULL,
  `volume_estimasi` int(100) DEFAULT NULL,
  `kondisi_ikan` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `hasil_tangkap`
--

INSERT INTO `hasil_tangkap` (`id_hasil`, `id_kapal`, `id_in`, `jenis_ikan`, `volume_timbang`, `volume_estimasi`, `kondisi_ikan`) VALUES
(48, 532, 58, 'Tuna', 12, 12, 'Fresh');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kapal`
--

CREATE TABLE `kapal` (
  `id_kapal` int(100) NOT NULL,
  `nama_kapal` varchar(100) NOT NULL,
  `GT` varchar(100) NOT NULL,
  `kelompok_gt` varchar(100) NOT NULL,
  `alat_tangkap` varchar(100) DEFAULT NULL,
  `alat_tangkap2` varchar(100) DEFAULT NULL,
  `alat_bantu_tangkap` varchar(100) NOT NULL,
  `tanggal_daftar` date NOT NULL DEFAULT current_timestamp(),
  `waktu_daftar` time NOT NULL DEFAULT current_timestamp(),
  `nama_pemilik` varchar(100) NOT NULL,
  `no_hp_pemilik` varchar(50) NOT NULL,
  `nama_nahkoda` varchar(50) NOT NULL,
  `abk` varchar(50) NOT NULL,
  `status_mesin_kapal` varchar(50) NOT NULL,
  `jenis_kapal` varchar(50) NOT NULL,
  `panjang_kapal` varchar(50) NOT NULL,
  `mesin_utama` varchar(50) NOT NULL,
  `tanda_selar` varchar(50) NOT NULL,
  `jenis_izin` varchar(50) NOT NULL,
  `izin_WPP` varchar(50) NOT NULL,
  `izin_PP` varchar(50) NOT NULL,
  `izin_AT` varchar(50) NOT NULL,
  `kondisi` varchar(50) DEFAULT 'Aktif',
  `avatar` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kapal`
--

INSERT INTO `kapal` (`id_kapal`, `nama_kapal`, `GT`, `kelompok_gt`, `alat_tangkap`, `alat_tangkap2`, `alat_bantu_tangkap`, `tanggal_daftar`, `waktu_daftar`, `nama_pemilik`, `no_hp_pemilik`, `nama_nahkoda`, `abk`, `status_mesin_kapal`, `jenis_kapal`, `panjang_kapal`, `mesin_utama`, `tanda_selar`, `jenis_izin`, `izin_WPP`, `izin_PP`, `izin_AT`, `kondisi`, `avatar`) VALUES
(532, 'Samudra Maritim', '2', '<5 GT', 'Payang', '', '-', '2021-09-29', '19:32:57', 'Multi Samudra Fishindo PT.', '08564232212', 'Gugun', '12', 'Motor Tempel', 'Penangkap', '100', '', '', '', '', '', '', 'Aktif', ''),
(533, 'Araya', '22', '20-30 GT', 'Pancing Ulur', '', '-', '2021-09-29', '19:52:48', 'Agun Saprudin', '08616223452', 'Ali', '4', 'Motor Tempel', 'Penangkap', '100', '', '', 'Daerah', '', '', '', 'Aktif', ''),
(537, 'Utomo Lewih Gampang', '195', '>100 GT', 'Payang', '', '', '2021-11-17', '09:07:45', 'PT. Fishindo', '0861622342', 'Cecep', '13', 'Motor Tempel', 'Penangkap', '10', '', '', '', '', '', '', 'Aktif', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keberangkatan`
--

CREATE TABLE `keberangkatan` (
  `id_out` int(100) NOT NULL,
  `id_kapal` int(100) NOT NULL,
  `id_in` int(100) NOT NULL,
  `tanggal_out` date NOT NULL,
  `waktu_out` time NOT NULL,
  `no_SPB` varchar(50) NOT NULL,
  `no_STBLKK` varchar(50) NOT NULL,
  `tujuan_berangkat` varchar(100) NOT NULL,
  `daerah_asal` varchar(100) NOT NULL,
  `plb_tujuan` varchar(100) NOT NULL,
  `bbm` int(100) NOT NULL,
  `solar` int(100) NOT NULL,
  `minyak_or_gas` int(100) NOT NULL,
  `es` int(100) NOT NULL,
  `air` int(100) NOT NULL,
  `bensin` int(100) NOT NULL,
  `beras` int(100) NOT NULL,
  `lainnya_rp` int(100) DEFAULT NULL,
  `oli` int(100) NOT NULL,
  `garam` int(100) NOT NULL,
  `umpan` int(100) NOT NULL,
  `bekal_lainnya` varchar(50) NOT NULL,
  `lokasi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `keberangkatan`
--

INSERT INTO `keberangkatan` (`id_out`, `id_kapal`, `id_in`, `tanggal_out`, `waktu_out`, `no_SPB`, `no_STBLKK`, `tujuan_berangkat`, `daerah_asal`, `plb_tujuan`, `bbm`, `solar`, `minyak_or_gas`, `es`, `air`, `bensin`, `beras`, `lainnya_rp`, `oli`, `garam`, `umpan`, `bekal_lainnya`, `lokasi`) VALUES
(21, 532, 58, '2021-09-23', '01:45:00', '', '', 'Menangkap Ikan', 'Pelabuhanratu', 'Pelabuhan Merak', 0, 0, 0, 0, 0, 0, 0, 1000000, 0, 0, 0, '', 'Kolam 2');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kedatangan`
--

CREATE TABLE `kedatangan` (
  `id_in` int(100) NOT NULL,
  `id_kapal` int(100) NOT NULL,
  `tanggal_in` date NOT NULL,
  `waktu_in` time NOT NULL,
  `spb_asal` varchar(50) NOT NULL,
  `lokasi_in` varchar(50) NOT NULL,
  `kegiatan` varchar(50) DEFAULT NULL,
  `lainnya` varchar(50) DEFAULT NULL,
  `status_keberangkatan` varchar(50) NOT NULL DEFAULT 'Belum'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kedatangan`
--

INSERT INTO `kedatangan` (`id_in`, `id_kapal`, `tanggal_in`, `waktu_in`, `spb_asal`, `lokasi_in`, `kegiatan`, `lainnya`, `status_keberangkatan`) VALUES
(58, 532, '2021-09-29', '21:11:00', '', 'Kolam 2', 'Bongkar Ikan', '', 'Sudah'),
(74, 533, '2021-09-19', '09:45:00', '', 'Kolam 1', 'Bongkar Ikan', '', 'Belum');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(50) NOT NULL,
  `role` varchar(50) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `tanggal_register` date NOT NULL,
  `waktu_register` time NOT NULL,
  `no_hp` varchar(50) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `avatar` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `role`, `nama_lengkap`, `email`, `username`, `password`, `tanggal_register`, `waktu_register`, `no_hp`, `alamat`, `avatar`) VALUES
(17, 'Admin', 'Lingga Nazila P.', 'lingganazila@gmail.com', 'admin2', '$2y$10$koF76W41RFgqfhY/H0etu.3F3i/ISqiTyXxyP47xg1UGWx4ASQepu', '2021-09-05', '11:19:38', '085778344671', 'Cikakak', '619a49b521a3d.jpeg'),
(19, 'Admin', 'M. Robbani', 'robbani@gmail.com', 'admin1', '$2y$10$UQkRqjPPMzLPR/W5cchKOOyWveyk2x/vrtuJGPRjich7/1rqMFIvO', '2021-09-05', '12:09:17', '08561300424', 'Pelabuhanratu', ''),
(23, 'User', 'Lingga Nazila P.', 'lingga@gmail.com', 'user1', '$2y$10$m9402VLoCIQDoukimN2f4utLNXeAm81DjnsXMbwPjBUEUWMRcwPbi', '2021-09-07', '01:36:35', '085778344670', 'Cikakak', '619a48193e4fe.jpeg'),
(29, 'User', 'M. Robbani', 'robbani@gmail.com', 'user2', '$2y$10$Q4AIpRDa.uc3I1xkIDA9fumkuhy1yTadAzvXYrah4Q4p82WvbQq8a', '2021-11-21', '17:55:20', '08562716777', 'Pelabuhanratu', ''),
(30, 'User', 'Andang', 'andang@gmail.com', 'user3', '$2y$10$syHfNWEomJ8EYXTuy/uTtedSmwztW3FoXBwMLx0XxI5u2UkKDaDde', '2021-11-21', '20:25:57', '08771215099', 'Pelabuhanratu', ''),
(31, 'Admin', 'Andang', 'andang@gmail.com', 'admin3', '$2y$10$mpnDIj8vlzUh9gs/5Bd3TuTtCYbi/f0iTdR0RM0PR/ymzYjxlWh.e', '2021-11-21', '20:27:49', '08771215099', 'Pelabuhanratu', '');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `hasil_tangkap`
--
ALTER TABLE `hasil_tangkap`
  ADD PRIMARY KEY (`id_hasil`),
  ADD KEY `id_kapal` (`id_kapal`),
  ADD KEY `id_out` (`id_in`) USING BTREE;

--
-- Indeks untuk tabel `kapal`
--
ALTER TABLE `kapal`
  ADD PRIMARY KEY (`id_kapal`);

--
-- Indeks untuk tabel `keberangkatan`
--
ALTER TABLE `keberangkatan`
  ADD PRIMARY KEY (`id_out`) USING BTREE,
  ADD KEY `id_kapal` (`id_kapal`),
  ADD KEY `id_in` (`id_in`);

--
-- Indeks untuk tabel `kedatangan`
--
ALTER TABLE `kedatangan`
  ADD PRIMARY KEY (`id_in`) USING BTREE,
  ADD KEY `id_kapal` (`id_kapal`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `hasil_tangkap`
--
ALTER TABLE `hasil_tangkap`
  MODIFY `id_hasil` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT untuk tabel `kapal`
--
ALTER TABLE `kapal`
  MODIFY `id_kapal` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=545;

--
-- AUTO_INCREMENT untuk tabel `keberangkatan`
--
ALTER TABLE `keberangkatan`
  MODIFY `id_out` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `kedatangan`
--
ALTER TABLE `kedatangan`
  MODIFY `id_in` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `hasil_tangkap`
--
ALTER TABLE `hasil_tangkap`
  ADD CONSTRAINT `hasil_tangkap_ibfk_3` FOREIGN KEY (`id_kapal`) REFERENCES `kapal` (`id_kapal`) ON DELETE CASCADE,
  ADD CONSTRAINT `hasil_tangkap_ibfk_4` FOREIGN KEY (`id_in`) REFERENCES `kedatangan` (`id_in`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `keberangkatan`
--
ALTER TABLE `keberangkatan`
  ADD CONSTRAINT `keberangkatan_ibfk_1` FOREIGN KEY (`id_kapal`) REFERENCES `kapal` (`id_kapal`) ON DELETE CASCADE,
  ADD CONSTRAINT `keberangkatan_ibfk_2` FOREIGN KEY (`id_in`) REFERENCES `kedatangan` (`id_in`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kedatangan`
--
ALTER TABLE `kedatangan`
  ADD CONSTRAINT `kedatangan_ibfk_1` FOREIGN KEY (`id_kapal`) REFERENCES `kapal` (`id_kapal`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
