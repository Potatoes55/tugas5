-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 16, 2025 at 11:37 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `email_admin` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `nama`, `email_admin`) VALUES
(1, 'admin', 'admin@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `id_dosen` varchar(6) NOT NULL,
  `nama_dosen` varchar(25) NOT NULL,
  `email_dosen` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`id_dosen`, `nama_dosen`, `email_dosen`) VALUES
('AN1235', 'ari budi setiadi', 'ari@gmail.com'),
('HA1235', 'herjuna ardi s.kom m.kom', 'herjuna@gmail.com'),
('HN1235', 'hasirun s.kom m.kom', 'hasirun@gmail.com'),
('SN1234', 'siti nasiroh ', 'siti@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `matkul`
--

CREATE TABLE `matkul` (
  `kode_mk` varchar(6) NOT NULL,
  `nama_mk` varchar(25) NOT NULL,
  `sks` int(6) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `matkul`
--

INSERT INTO `matkul` (`kode_mk`, `nama_mk`, `sks`, `tanggal`, `jam`) VALUES
('CC1234', 'cloud computing', 2, '2025-11-25', '16:40:00'),
('DBMS13', 'database manajemen sistem', 3, '2025-11-20', '08:00:00'),
('MP1234', 'metopen', 2, '2025-11-18', '08:00:00'),
('PA1235', 'pegenalan ai', 3, '2025-11-20', '10:00:00'),
('SEO123', 'SEO', 3, '2025-11-16', '13:30:00'),
('SO4321', 'sistem operaasi', 2, '2025-11-19', '09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `mhs`
--

CREATE TABLE `mhs` (
  `nim` int(15) NOT NULL,
  `nama_mhs` varchar(30) NOT NULL,
  `prodi` varchar(15) NOT NULL,
  `email_mhs` varchar(20) NOT NULL,
  `no_hp` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mhs`
--

INSERT INTO `mhs` (`nim`, `nama_mhs`, `prodi`, `email_mhs`, `no_hp`) VALUES
(555555, 'bagas arya karebet', 'teknik mesin', '', 0),
(2304044, 'sidiq ali mustofa', 'informatika', 'sidiq@gmail.com', 8123456),
(2304046, 'abdul nur fansyah', 'informatika', 'abdul@gmail.com', 9877667),
(2305080, 'ridho pangestu', 'agribisnis', '', 0),
(2305099, 'rafi sayhputra rinaldi', 'teknik mesin', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `perkuliahan`
--

CREATE TABLE `perkuliahan` (
  `id` int(11) NOT NULL,
  `id_dosen` varchar(6) NOT NULL,
  `kode_mk` varchar(6) NOT NULL,
  `nim` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `perkuliahan`
--

INSERT INTO `perkuliahan` (`id`, `id_dosen`, `kode_mk`, `nim`) VALUES
(29, 'SN1234', 'SEO123', 2304046),
(30, 'SN1234', 'MP1234', 2304046),
(32, 'SN1234', 'CC1234', 2304046),
(33, 'SN1234', 'DBMS13', 2304046),
(34, 'SN1234', 'PA1235', 2304046),
(35, 'SN1234', 'SO4321', 2304046),
(36, 'SN1234', 'CC1234', 2304044),
(37, 'SN1234', 'DBMS13', 2304044),
(38, 'SN1234', 'MP1234', 2304044),
(39, 'SN1234', 'PA1235', 2304044),
(40, 'SN1234', 'SEO123', 2304044),
(41, 'SN1234', 'SO4321', 2304044),
(42, 'HN1235', 'CC1234', 555555),
(43, 'AN1235', 'DBMS13', 555555),
(44, 'AN1235', 'MP1234', 555555),
(45, 'AN1235', 'PA1235', 555555),
(46, 'AN1235', 'SEO123', 555555),
(47, 'AN1235', 'SO4321', 555555);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(20) DEFAULT NULL,
  `pass` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `pass`) VALUES
(8, 'abdul@gmail.com', '$2y$10$JZB5FLcnPrbERqlze52ChuQ2TcSmNnQhfNZJNX6rVSSQ.ex7CCNQq'),
(10, 'admin@gmail.com', '$2y$10$wwKiwAtFWQeyyXvZYcmp..AKaVLOwWXf/MgShSSgNw/VPiLXQlmAG'),
(12, 'siti@gmail.com', '$2y$10$c94nfQYTwt/lVg7hTOJwAuRWxsNDufhnm7gIYzXStpKZ8bOv2eTGK'),
(13, 'sidiq@gmail.com', '$2y$10$NPkTW/LLVIN.JYPZTEBPUe3omSll5TbBFUE5qIwjk9I/7P1S5grOy');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email_admin`);

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`id_dosen`),
  ADD UNIQUE KEY `unique_dosen` (`id_dosen`,`nama_dosen`),
  ADD KEY `email` (`email_dosen`);

--
-- Indexes for table `matkul`
--
ALTER TABLE `matkul`
  ADD PRIMARY KEY (`kode_mk`);

--
-- Indexes for table `mhs`
--
ALTER TABLE `mhs`
  ADD PRIMARY KEY (`nim`),
  ADD KEY `email` (`email_mhs`);

--
-- Indexes for table `perkuliahan`
--
ALTER TABLE `perkuliahan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_perkuliahan` (`nim`,`kode_mk`),
  ADD KEY `id_dosen` (`id_dosen`),
  ADD KEY `kode_mk` (`kode_mk`),
  ADD KEY `nim` (`nim`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_mhs` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `perkuliahan`
--
ALTER TABLE `perkuliahan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `perkuliahan`
--
ALTER TABLE `perkuliahan`
  ADD CONSTRAINT `perkuliahan_ibfk_1` FOREIGN KEY (`nim`) REFERENCES `mhs` (`nim`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `perkuliahan_ibfk_2` FOREIGN KEY (`id_dosen`) REFERENCES `dosen` (`id_dosen`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `perkuliahan_ibfk_3` FOREIGN KEY (`kode_mk`) REFERENCES `matkul` (`kode_mk`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
