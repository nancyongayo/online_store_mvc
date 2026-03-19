-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 19, 2026 at 04:41 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `online_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`) VALUES
(1, 'Classic White T-Shirt', 'Soft cotton tee, regular fit.', 250.00, 'white-tee.jpg'),
(2, 'Slim Fit Jeans', 'Stretch denim jeans with a modern cut.', 380.00, 'slim-jeans.jpg'),
(3, 'Running Sneakers', 'Lightweight sneakers for daily runs.', 999.00, 'running-sneakers.jpg'),
(4, 'Canvas Backpack', 'Durable backpack with laptop sleeve.', 220.00, 'canvas-backpack.jpg'),
(5, 'Analog Watch', 'Minimal analog watch with leather strap.', 1245.00, 'analog-watch.jpg'),
(6, 'Wireless Earbuds', 'Bluetooth earbuds with charging case.', 1800.00, 'wireless-earbuds.jpg'),
(7, 'Hoodie Jacket', 'Cozy fleece hoodie for all-day comfort.', 670.00, 'hoodie-jacket.jpg'),
(8, 'Sunglasses', 'UV400 protection, classic frame style.', 150.00, 'sunglasses.jpg'),
(9, 'Stainless Water Bottle', 'Insulated bottle keeps drinks cold/hot.', 99.00, 'water-bottle.jpg'),
(10, 'Desk Lamp', 'LED desk lamp with adjustable brightness.', 350.00, 'desk-lamp.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
