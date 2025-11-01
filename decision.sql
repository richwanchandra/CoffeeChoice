-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 04, 2025 at 08:38 AM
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
-- Database: `decision`
--

-- --------------------------------------------------------

--
-- Table structure for table `coffeeshop`
--

CREATE TABLE `coffeeshop` (
  `id` int(3) NOT NULL,
  `name` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `mapurl` text NOT NULL,
  `image` text NOT NULL,
  `description` text NOT NULL,
  `kualitaskopi` int(2) NOT NULL,
  `harga` int(2) NOT NULL,
  `suasana` int(2) NOT NULL,
  `pelayanan` int(2) NOT NULL,
  `lokasi` int(2) NOT NULL,
  `rating` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coffeeshop`
--

INSERT INTO `coffeeshop` (`id`, `name`, `address`, `mapurl`, `image`, `description`, `kualitaskopi`, `harga`, `suasana`, `pelayanan`, `lokasi`, `rating`) VALUES
(1, 'Kopitogram', 'Jakarta Barat', 'https://maps.app.goo.gl/Ht9iiLZ38kUorfBa6', 'https://nnc-media.netralnews.com/2025/04/IMG-Netral-News-User-13436-VPUD1R6QHC.jpg', 'Coffee shop modern dengan suasana cozy dan kopi berkualitas tinggi', 5, 3, 4, 4, 4, 4.5),
(2, 'Titik Koma', 'Jakarta Barat', 'https://maps.app.goo.gl/zToiSFARdATxqsMj9', 'https://kopinian.com/wp-content/uploads/2023/12/13titikkoma.webp', 'Specialty coffee dengan berbagai pilihan single origin dan suasana minimalis', 4, 4, 5, 4, 4, 4.3),
(3, 'Brothers and Coffee', 'Jakarta Barat', 'https://maps.app.goo.gl/B2TynWivSZFth2tN6', 'https://lh3.googleusercontent.com/p/AF1QipMHDdZWn9f9Bv-5KPLt6Smctfr5lMdnBDIZuPfv=s680-w680-h510-rw', 'Konsep coffee shop tradisional dengan cita rasa kopi Indonesia yang autentik', 4, 5, 3, 3, 5, 4);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `coffeeshop`
--
ALTER TABLE `coffeeshop`
  ADD PRIMARY KEY (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
