-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 28, 2026 at 10:30 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `marketplace`
--

-- --------------------------------------------------------

--
-- Table structure for table `produkty`
--

CREATE TABLE `produkty` (
  `id` int(11) NOT NULL,
  `nazwa` varchar(100) DEFAULT NULL,
  `opis` text DEFAULT NULL,
  `cena` decimal(10,2) DEFAULT NULL,
  `status` enum('dostepny','sprzedany') DEFAULT 'dostepny',
  `user_id` int(11) DEFAULT NULL,
  `data_dodania` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produkty`
--

INSERT INTO `produkty` (`id`, `nazwa`, `opis`, `cena`, `status`, `user_id`, `data_dodania`) VALUES
(6, 'Samolot', 'Lata i spiewa', 1000.00, 'sprzedany', 3, '2026-04-19 20:58:09'),
(13, 'Tablet', 'Apple', 3000.00, 'sprzedany', 5, '2026-04-21 19:35:32'),
(14, 'Laptop', 'Dobry do nauki', 2500.00, 'sprzedany', 5, '2026-04-21 19:36:05'),
(15, 'Cytryna', 'Można ją zjeść', 5.00, 'dostepny', 1, '2026-04-21 19:37:43');

-- --------------------------------------------------------

--
-- Table structure for table `uzytkownicy`
--

CREATE TABLE `uzytkownicy` (
  `id` int(11) NOT NULL,
  `login` varchar(50) DEFAULT NULL,
  `haslo` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `uzytkownicy`
--

INSERT INTO `uzytkownicy` (`id`, `login`, `haslo`, `email`) VALUES
(1, 'olka', '$2y$10$ieDwkeA.VmabUh9iUZ4ShOsBPTTiNlVlYmqJoDFU0J9U5SuoAprsC', 'olka@gmail.com'),
(3, 'patryk', '$2y$10$VxgYSOrwyqufKsL71jeLku9jM3DCwquxvoPZYCMjTVSyxXg.nLrYu', 'patryk@email.pl'),
(4, 'kacper', '$2y$10$Q49Nb.MtHlQs6Bx89jXK4uAPB0rsJaZDs2QVPAdhjb60A6lh21h0m', 'kacper@gmail.com'),
(5, 'karolina', '$2y$10$DQhhHyIMGN4m/n4GrNLzG.HKSI4xfdJK6BQFo.eSb3WVyHXC2jMQK', 'karola@email.pl'),
(9, 'robert', '$2y$10$xjXNVjutO1A/FDrVybKKKOvO14i7YdN0z/ke//hG2cXgxrI.Bc8RW', 'robert@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `zakupy`
--

CREATE TABLE `zakupy` (
  `id` int(11) NOT NULL,
  `produkt_id` int(11) DEFAULT NULL,
  `kupujacy_id` int(11) DEFAULT NULL,
  `data_zakupu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `zakupy`
--

INSERT INTO `zakupy` (`id`, `produkt_id`, `kupujacy_id`, `data_zakupu`) VALUES
(1, 13, 9, '2026-04-23 13:16:34'),
(2, 14, 9, '2026-04-23 13:16:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `produkty`
--
ALTER TABLE `produkty`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `uzytkownicy`
--
ALTER TABLE `uzytkownicy`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `zakupy`
--
ALTER TABLE `zakupy`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produkt_id` (`produkt_id`),
  ADD KEY `kupujacy_id` (`kupujacy_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `produkty`
--
ALTER TABLE `produkty`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `uzytkownicy`
--
ALTER TABLE `uzytkownicy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `zakupy`
--
ALTER TABLE `zakupy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `produkty`
--
ALTER TABLE `produkty`
  ADD CONSTRAINT `produkty_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `uzytkownicy` (`id`),
  ADD CONSTRAINT `produkty_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `uzytkownicy` (`id`),
  ADD CONSTRAINT `produkty_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `uzytkownicy` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `zakupy`
--
ALTER TABLE `zakupy`
  ADD CONSTRAINT `zakupy_ibfk_1` FOREIGN KEY (`produkt_id`) REFERENCES `produkty` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `zakupy_ibfk_2` FOREIGN KEY (`kupujacy_id`) REFERENCES `uzytkownicy` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
