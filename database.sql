-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 26, 2026 at 11:43 AM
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
-- Database: `webdailyjournal`
--

-- --------------------------------------------------------

--
-- Table structure for table `ai_log`
--

CREATE TABLE `ai_log` (
  `id` int(11) NOT NULL,
  `article_id` int(11) DEFAULT NULL,
  `pesan` text DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `article`
--

CREATE TABLE `article` (
  `id` int(11) NOT NULL,
  `judul` text DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `gambar` text DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `tag` varchar(255) DEFAULT NULL,
  `mood` varchar(20) DEFAULT NULL,
  `suasana` varchar(50) DEFAULT NULL,
  `status_ai` varchar(20) NOT NULL DEFAULT 'belum'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `article`
--

INSERT INTO `article` (`id`, `judul`, `isi`, `gambar`, `tanggal`, `username`, `tag`, `mood`, `suasana`, `status_ai`) VALUES
(1, 'Sunlit Corner Florist', 'Fresh bouquets of yellow daisies, red tulips, and pink blossoms bathed in warm morning sunlight along a quiet sidewalk.', 'flowers.jpeg', '2026-12-08 15:30:00', 'admin', NULL, NULL, NULL, 'belum'),
(2, 'Hidden Emerald Lagoon', 'A serene turquoise pond surrounded by lush green foliage, framed by a leaning tree trunk and gentle cascading waterfalls in the background.', 'lake.jpeg', '2026-12-08 15:31:00', 'admin', NULL, NULL, NULL, 'belum'),
(3, 'Golden Hour on the Meadow', 'Rolling green hills and wild grass glowing under the warm afternoon sun, shaded by the sprawling branches of a large oak tree.', 'meadow.jpeg', '2026-12-08 15:32:00', 'admin', NULL, NULL, NULL, 'belum'),
(4, 'Twilight at Tuileries Garden', 'A classic Parisian view featuring a giant Ferris wheel, historic French architecture, and birds flying across a soft pastel evening sky.', 'paris.jpeg', '2026-12-08 15:33:00', 'admin', NULL, NULL, NULL, 'belum'),
(5, 'Coastal Sunset Ride', 'A peaceful view of the ocean horizon at sunset seen through the windows of an empty vintage commuter train.', 'train.jpeg', '2026-12-08 15:34:00', 'admin', NULL, NULL, NULL, 'belum');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `judul` text DEFAULT NULL,
  `gambar` text DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `judul`, `gambar`, `tanggal`, `username`) VALUES
(1, 'Dewangga', 'galeri4.jpg', '2026-12-26 18:30:00', 'admin'),
(2, 'Saskia dan Caroline', 'galeri3.jpg', '2026-12-26 18:31:00', 'admin'),
(3, 'Dhinie', 'galeri2.jpg', '2026-12-26 18:32:00', 'admin'),
(4, 'Kelompok Cinta PBW', 'galeri1.jpg', '2026-12-26 18:33:00', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` text NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `foto`) VALUES
(1, 'admin', '$2y$10$Kxad3NRgtEF4uozg.8H9FemTJLElN3/9ZRQCHQ9plwzup/3tCTsai', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ai_log`
--
ALTER TABLE `ai_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ai_log`
--
ALTER TABLE `ai_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `article`
--
ALTER TABLE `article`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
