-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Gegenereerd op: 04 dec 2026 om 12:45
-- Serverversie: 9.7.1
-- PHP-versie: 8.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gamespark`
--

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `game data`
--

CREATE TABLE `game data` (
  `id` int NOT NULL,
  `naam` varchar(100) NOT NULL,
  `platform` varchar(20) NOT NULL,
  `genre` varchar(200) NOT NULL,
  `release date` date NOT NULL,
  `status` varchar(25) NOT NULL,
  `beoordeling` varchar(100) DEFAULT NULL,
  `volgorde` int NOT NULL DEFAULT '0',
  `folder_id` int DEFAULT NULL,
  `beschrijving` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  `afbeelding` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='Tabel met gegevens van games';

--
-- Gegevens worden geëxporteerd voor tabel `game data`
--

INSERT INTO `game data` (`id`, `naam`, `platform`, `genre`, `release date`, `status`, `beoordeling`, `volgorde`, `folder_id`, `beschrijving`, `afbeelding`) VALUES
(1, 'Hollow Knight', 'PC', 'Indie', '2017-02-24', 'In bezit', NULL, 0, NULL, NULL, NULL),
(2, 'Undertale', 'Xbox ', 'Indie', '2015-09-15', 'Uitgespeeld', '☆☆☆☆☆', 0, NULL, NULL, NULL),
(3, 'Team Fortress 2', 'PC', 'First-person shooter', '2007-10-10', 'Speelt nu', '☆☆☆☆☆', 0, NULL, NULL, NULL),
(4, 'Super Smash Bros Ultimate', 'Nintendo ', 'Vechten', '2018-12-07', 'Wishlist', NULL, 0, NULL, NULL, NULL),
(5, 'Persona 3 Reload', 'Xbox', 'RPG', '2024-02-02', 'Speelt nu', '☆☆☆☆', 0, NULL, NULL, NULL),
(6, 'Persona 3 Reload', 'xbox', 'rpg', '2024-02-02', 'speelt_nu', '4', 0, NULL, NULL, NULL),
(7, 'Mortal Kombat 1', 'playstation', 'vechten', '2023-09-19', 'speelt_nu', '3', 0, NULL, NULL, NULL),
(8, 'NBA 2K27', 'playstation', 'sport', '2026-09-04', 'wishlist', '5', 0, NULL, NULL, NULL),
(9, '', 'playstation', 'vechten', '2023-09-04', 'in_bezit', '3', 0, NULL, NULL, NULL),
(10, '', 'playstation', 'vechten', '2023-09-04', 'in_bezit', '3', 0, NULL, NULL, NULL),
(11, '', 'pc', 'puzzel', '2027-04-21', 'wishlist', '5', 0, NULL, NULL, NULL),
(12, '', 'pc', 'rpg', '2027-04-21', 'in_bezit', '5', 0, NULL, NULL, NULL),
(13, 'test 1', 'playstation', 'sport', '2011-02-23', 'wishlist', '5', 0, NULL, NULL, NULL),
(14, 'Team Fortress 2', 'pc', 'first-person shooter', '2007-10-10', 'in_bezit', '5', 0, NULL, NULL, NULL),
(15, 'Test december', 'nintendo', 'indie', '2011-01-01', 'uitgespeeld', '☆☆☆☆☆', 0, NULL, 'Deze spel is echt goed', 'hollow-knight.png');

--
-- Indexen voor geëxporteerde tabellen
--

--
-- Indexen voor tabel `game data`
--
ALTER TABLE `game data`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT voor geëxporteerde tabellen
--

--
-- AUTO_INCREMENT voor een tabel `game data`
--
ALTER TABLE `game data`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
