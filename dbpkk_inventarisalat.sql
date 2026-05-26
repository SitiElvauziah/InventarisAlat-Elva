-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2026 at 02:37 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbpkk_inventarisalat`
--

-- --------------------------------------------------------

--
-- Table structure for table `detailpinjam`
--

CREATE TABLE `detailpinjam` (
  `id_peminjaman` int(11) NOT NULL,
  `id_alat` int(11) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detailpinjam`
--

INSERT INTO `detailpinjam` (`id_peminjaman`, `id_alat`, `qty`) VALUES
(1, 12, 3);

-- --------------------------------------------------------

--
-- Table structure for table `jenispinjam`
--

CREATE TABLE `jenispinjam` (
  `id_pinjam` int(11) NOT NULL,
  `jenis_peminjam` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jenispinjam`
--

INSERT INTO `jenispinjam` (`id_pinjam`, `jenis_peminjam`) VALUES
(1, 'siswa'),
(2, 'guru'),
(3, 'teknisi'),
(4, 'lainnya');

-- --------------------------------------------------------

--
-- Table structure for table `kondisi`
--

CREATE TABLE `kondisi` (
  `id_kondisi` int(11) NOT NULL,
  `nama_kondisi` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kondisi`
--

INSERT INTO `kondisi` (`id_kondisi`, `nama_kondisi`) VALUES
(1, 'Tersedia'),
(2, 'Rusak'),
(3, 'Perbaikan');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id` int(11) NOT NULL,
  `nama_role` varchar(20) NOT NULL,
  `color_pill` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id`, `nama_role`, `color_pill`) VALUES
(1, 'admin', 'primary'),
(2, 'petugas', 'secondary');

-- --------------------------------------------------------

--
-- Table structure for table `talat`
--

CREATE TABLE `talat` (
  `id_alat` int(11) NOT NULL,
  `nama_alat` varchar(50) NOT NULL,
  `kode_alat` varchar(20) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `id_lokasi` int(11) NOT NULL,
  `id_kondisi` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `stok_tersedia` int(11) NOT NULL,
  `stok_perbaikan` int(11) NOT NULL,
  `stok_rusak` int(11) NOT NULL,
  `tgl_masuk` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `talat`
--

INSERT INTO `talat` (`id_alat`, `nama_alat`, `kode_alat`, `id_kategori`, `id_lokasi`, `id_kondisi`, `stok`, `stok_tersedia`, `stok_perbaikan`, `stok_rusak`, `tgl_masuk`) VALUES
(15, 'spidol', 'ALT-013', 7, 4, 1, 4, 3, 1, 0, '0000-00-00'),
(16, 'AC', 'ALT-014', 1, 1, 0, 3, 2, 0, 1, '2026-05-19'),
(17, 'Bola', 'ALT-015', 3, 2, 0, 10, 9, 1, 0, '0000-00-00'),
(19, 'Kertas', 'ALT-016', 7, 3, 0, 8, 8, 0, 0, '2026-05-26'),
(20, 'Obeng', 'ALT-017', 2, 5, 0, 6, 6, 0, 0, '2026-05-26'),
(21, 'TV', 'ALT-018', 1, 1, 0, 7, 7, 0, 0, '2026-05-26'),
(22, 'Kamera', 'ALT-019', 8, 2, 0, 9, 9, 0, 0, '2026-05-26'),
(23, 'Sapu', 'ALT-020', 4, 3, 0, 10, 8, 0, 0, '2026-05-26'),
(24, 'Pulpen', 'ALT-021', 7, 4, 0, 12, 12, 0, 0, '2026-05-26'),
(25, 'Stopkontak', 'ALT-022', 1, 5, 0, 8, 8, 0, 0, '2026-05-26');

-- --------------------------------------------------------

--
-- Table structure for table `tkategori`
--

CREATE TABLE `tkategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tkategori`
--

INSERT INTO `tkategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Elektronik'),
(2, 'Furnitur & Perabot'),
(3, 'Alat Praktik & Ekstrakurikuler'),
(4, 'Kebersihan & Kesehatan'),
(5, 'Bangunan'),
(7, 'ATK'),
(8, 'Multimedia');

-- --------------------------------------------------------

--
-- Table structure for table `tlokasi`
--

CREATE TABLE `tlokasi` (
  `id_lokasi` int(11) NOT NULL,
  `nama_lokasi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tlokasi`
--

INSERT INTO `tlokasi` (`id_lokasi`, `nama_lokasi`) VALUES
(1, 'Gudang A'),
(2, 'Gudang B'),
(3, 'Gudang C'),
(4, 'Gudang D'),
(5, 'Gudang E');

-- --------------------------------------------------------

--
-- Table structure for table `tpeminjam`
--

CREATE TABLE `tpeminjam` (
  `id_peminjam` int(11) NOT NULL,
  `nama_peminjam` varchar(50) NOT NULL,
  `kontak` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `jenis_peminjam` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tpeminjam`
--

INSERT INTO `tpeminjam` (`id_peminjam`, `nama_peminjam`, `kontak`, `alamat`, `jenis_peminjam`) VALUES
(1, 'bubu', '2147483647', 'Cimahi', 4),
(2, 'caa', '09987976565', 'bdg', 3),
(4, 'utii', '89494717417', 'Margaasih', 2),
(6, 'yaya', '013184819481', 'baros', 1),
(7, 'kaka', '0912038198', 'ciseupan', 1),
(8, 'kanisa imut', '23456782345', 'melong', 3),
(9, 'adel', '748843828', 'cisaat', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tpeminjaman`
--

CREATE TABLE `tpeminjaman` (
  `id_peminjaman` int(11) NOT NULL,
  `id_peminjam` int(11) NOT NULL,
  `id_petugas` int(11) NOT NULL,
  `id_alat` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `batas_kembali` date DEFAULT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan') NOT NULL,
  `id_lokasi` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tpeminjaman`
--

INSERT INTO `tpeminjaman` (`id_peminjaman`, `id_peminjam`, `id_petugas`, `id_alat`, `qty`, `tgl_pinjam`, `batas_kembali`, `tgl_kembali`, `status`, `id_lokasi`) VALUES
(41, 6, 2, 17, 1, '2026-05-26', '2026-06-02', '2026-05-26', 'dikembalikan', 2),
(42, 8, 1, 17, 1, '2026-05-22', '2026-05-25', '2026-05-26', 'dipinjam', 2),
(43, 4, 1, 17, 2, '2026-05-25', '2026-06-01', '2026-05-26', 'dikembalikan', 2),
(44, 9, 1, 19, 2, '2026-05-26', '2026-06-02', '2026-05-26', 'dikembalikan', 3),
(45, 2, 2, 23, 2, '2026-05-26', '2026-06-02', NULL, 'dipinjam', 3);

-- --------------------------------------------------------

--
-- Table structure for table `tpetugas`
--

CREATE TABLE `tpetugas` (
  `id_petugas` int(11) NOT NULL,
  `nama_petugas` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL,
  `hak` enum('admin','petugas') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tpetugas`
--

INSERT INTO `tpetugas` (`id_petugas`, `nama_petugas`, `email`, `username`, `password`, `hak`) VALUES
(1, 'Elva', 'elva@gmail.com', 'a', 'a', 'admin'),
(2, 'Umay', 'umay@gmail.com', 'b', 'b', 'petugas');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `username` varchar(10) NOT NULL,
  `password` varchar(60) NOT NULL,
  `role_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `username`, `password`, `role_id`) VALUES
(1, 'admin', 'admin@gmail.com', 'admin', '$2y$10$dD0W8z/40vZcv9ZpVhU9PODpHArtUIj5RUTYwSN7MouPlcF7ep47m', 1),
(2, 'Bun', 'bun@gmail.com', 'bun', '$2y$10$RCb2BnrexXtrvwsA6YAF8.ZnJjHhYtEWrfJK4kJvVGjWuC07NuaDi', 2),
(3, 'niy', 'niyu@gmail.com', 'niyu', '$2y$10$LtJRb9mmID2i86Hgq7u8/umCjBP58aBHDmYKvKpq1r/jqTnebZb6G', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detailpinjam`
--
ALTER TABLE `detailpinjam`
  ADD KEY `id_peminjaman` (`id_peminjaman`);

--
-- Indexes for table `jenispinjam`
--
ALTER TABLE `jenispinjam`
  ADD PRIMARY KEY (`id_pinjam`);

--
-- Indexes for table `kondisi`
--
ALTER TABLE `kondisi`
  ADD PRIMARY KEY (`id_kondisi`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `talat`
--
ALTER TABLE `talat`
  ADD PRIMARY KEY (`id_alat`);

--
-- Indexes for table `tkategori`
--
ALTER TABLE `tkategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `tlokasi`
--
ALTER TABLE `tlokasi`
  ADD PRIMARY KEY (`id_lokasi`);

--
-- Indexes for table `tpeminjam`
--
ALTER TABLE `tpeminjam`
  ADD PRIMARY KEY (`id_peminjam`);

--
-- Indexes for table `tpeminjaman`
--
ALTER TABLE `tpeminjaman`
  ADD PRIMARY KEY (`id_peminjaman`);

--
-- Indexes for table `tpetugas`
--
ALTER TABLE `tpetugas`
  ADD PRIMARY KEY (`id_petugas`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jenispinjam`
--
ALTER TABLE `jenispinjam`
  MODIFY `id_pinjam` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kondisi`
--
ALTER TABLE `kondisi`
  MODIFY `id_kondisi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `talat`
--
ALTER TABLE `talat`
  MODIFY `id_alat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tkategori`
--
ALTER TABLE `tkategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tlokasi`
--
ALTER TABLE `tlokasi`
  MODIFY `id_lokasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tpeminjam`
--
ALTER TABLE `tpeminjam`
  MODIFY `id_peminjam` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tpeminjaman`
--
ALTER TABLE `tpeminjaman`
  MODIFY `id_peminjaman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `tpetugas`
--
ALTER TABLE `tpetugas`
  MODIFY `id_petugas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
