-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Cze 08, 2026 at 11:42 PM
-- Wersja serwera: 10.4.28-MariaDB
-- Wersja PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wypozyczalniadb`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `dane_uzytkownikow`
--

CREATE TABLE `dane_uzytkownikow` (
  `uzytkownik_id` int(11) NOT NULL,
  `imie` varchar(50) NOT NULL,
  `nazwisko` varchar(50) NOT NULL,
  `pesel` char(11) NOT NULL,
  `data_urodzenia` date NOT NULL,
  `adres_zamieszkania` varchar(150) NOT NULL,
  `kod_pocztowy` varchar(10) NOT NULL,
  `miasto` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

--
-- Dumping data for table `dane_uzytkownikow`
--

INSERT INTO `dane_uzytkownikow` (`uzytkownik_id`, `imie`, `nazwisko`, `pesel`, `data_urodzenia`, `adres_zamieszkania`, `kod_pocztowy`, `miasto`) VALUES
(2, 'Radosław', 'Piotrowski', '04232605972', '2004-03-26', 'Sportowa', '21-400', 'Łuków'),
(7, '', '', '', '2026-06-10', '', '', ''),
(8, 'Jan', 'Kowalski', '12345678911', '1999-06-16', 'Polna 2', '21-400', 'Łuków');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `kategorie`
--

CREATE TABLE `kategorie` (
  `id` int(11) NOT NULL,
  `nazwa` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

--
-- Dumping data for table `kategorie`
--

INSERT INTO `kategorie` (`id`, `nazwa`) VALUES
(1, 'Auta małe'),
(2, 'Auta miejskie'),
(3, 'Coupe'),
(10, 'Elektryczne'),
(4, 'Kabriolet'),
(5, 'Kombi'),
(6, 'Kompakt'),
(7, 'Minivan'),
(8, 'Sedan'),
(9, 'SUV');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `opinie`
--

CREATE TABLE `opinie` (
  `id` int(11) NOT NULL,
  `uzytkownik_id` int(11) NOT NULL,
  `samochod_id` int(11) NOT NULL,
  `ocena` int(11) NOT NULL CHECK (`ocena` between 1 and 5),
  `komentarz` text NOT NULL,
  `data_dodania` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

--
-- Dumping data for table `opinie`
--

INSERT INTO `opinie` (`id`, `uzytkownik_id`, `samochod_id`, `ocena`, `komentarz`, `data_dodania`) VALUES
(4, 2, 14, 5, 'asdasdasd', '2026-06-08 15:07:40'),
(5, 3, 16, 5, 'super', '2026-06-08 15:16:27'),
(7, 3, 16, 5, 'agsdgagsg', '2026-06-08 15:17:47'),
(9, 2, 16, 2, 'ehh', '2026-06-08 15:36:27');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `samochody`
--

CREATE TABLE `samochody` (
  `id` int(11) NOT NULL,
  `marka` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `rok_produkcji` int(11) NOT NULL,
  `cena_za_dobe` decimal(10,2) NOT NULL,
  `zdjecie` varchar(255) DEFAULT 'default.jpg',
  `status` enum('dostepny','wypozyczony','serwis') DEFAULT 'dostepny',
  `kategoria_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

--
-- Dumping data for table `samochody`
--

INSERT INTO `samochody` (`id`, `marka`, `model`, `rok_produkcji`, `cena_za_dobe`, `zdjecie`, `status`, `kategoria_id`) VALUES
(14, 'BMW', 'M3', 2023, 760.00, '8a123b6d46ac7eaa222482890bbf2f55.jpeg', 'dostepny', 8),
(15, 'Toyota', 'RAV4', 2020, 253.00, '444d99105257de8a7987418da391284a.jpg', 'serwis', 9),
(16, 'Audi', 'A4', 2024, 340.00, '8c53e75bf973d77df83d914b2fc98ce6.webp', 'dostepny', 5),
(20, 'Xiaomi', 'SU7', 2023, 450.00, '5afaa31f554e658a2e891f8072cf18b2.jpg', 'dostepny', 10),
(21, 'BMW', 'Seria 6', 2010, 250.00, '6e949c74e9b3d66168d108ecbb870176.jpg', 'dostepny', 4),
(22, 'Kia', 'Picanto', 2023, 150.00, '38cae159dccdeb2767fafeafe57d553c.jpg', 'dostepny', 1),
(23, 'Opel', 'Corsa', 2024, 140.00, 'ff623aab385cdef01c27015e577c4854.jpg', 'dostepny', 1),
(24, 'Honda', 'Jazz', 2023, 160.00, 'dffcbe8377c1bb75372d5008400e9ed2.jpg', 'serwis', 2),
(25, 'Seat', 'Ibiza', 2022, 170.00, '8840c79985b11f2ed4047c57fd6a682c.webp', 'dostepny', 2),
(26, 'Dodge', 'Chellenger', 2018, 480.00, 'b2a2e6144cdfda28be81bcc3498f6db1.jpg', 'dostepny', 3),
(27, 'Ford', 'Mustang', 2017, 520.00, '43daa49ba66fb00c0015f32dfd0e692e.jpg', 'dostepny', 3),
(28, 'Porsche', 'Boxster', 2012, 760.00, 'e5de9d0ebcc71c9bd6a28e8676f27789.jpg', 'dostepny', 4),
(29, 'Skoda', 'Octavia', 2024, 240.00, 'e48095071d9a48a6aef86b301df45fdb.jpg', 'dostepny', 5),
(30, 'Hyundai', 'I30', 2023, 220.00, '426b1730baf4a9906eb522b35ccbef24.webp', 'wypozyczony', 6),
(31, 'Ford', 'Fiesta', 2021, 190.00, '54b0287038e8518b820fe908ed12a007.webp', 'dostepny', 6),
(32, 'Chrysler', 'Pacifica', 2021, 230.00, '9705976c7b9fed21a3716ce1545c6801.webp', 'dostepny', 7),
(33, 'Honda', 'Odyssey', 2015, 230.00, '987cff3f2511bf457f1e87eead2a734c.jpg', 'dostepny', 7),
(34, 'Lexus', 'I350', 2024, 430.00, '9cd12e30a5af19cdc41a7e6ced71dfbc.jpg', 'dostepny', 8),
(35, 'Ford', 'Explorer', 2024, 360.00, 'fb799aba4c3d541d1bb49cae5f87b9c3.jpg', 'dostepny', 9),
(36, 'Tesla', 'Model Y', 2024, 300.00, '755faae3adaf4a1bfc38b62bd546b475.jpg', 'dostepny', 10);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `ulubione`
--

CREATE TABLE `ulubione` (
  `uzytkownik_id` int(11) NOT NULL,
  `samochod_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

--
-- Dumping data for table `ulubione`
--

INSERT INTO `ulubione` (`uzytkownik_id`, `samochod_id`) VALUES
(2, 14),
(2, 16),
(2, 26),
(2, 27),
(2, 34),
(2, 35),
(3, 16),
(3, 35);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `uzytkownicy`
--

CREATE TABLE `uzytkownicy` (
  `id` int(11) NOT NULL,
  `login` varchar(50) NOT NULL,
  `haslo` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `data_rejestracji` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

--
-- Dumping data for table `uzytkownicy`
--

INSERT INTO `uzytkownicy` (`id`, `login`, `haslo`, `email`, `is_admin`, `data_rejestracji`) VALUES
(2, 'admin', '$2y$10$09Toq917SrBluBleKGq4iu4Xvl/Ws4qd6AFs1Xs/RA16nIgIDe5tO', 'admin@wypozyczalnia.local', 1, '2026-06-07 16:28:07'),
(3, 'ktos', '$2y$10$x3A5HYSivN0AcPNpNsXptOWzRhFRb.Gx7eD1jmkmF8rbuIjiLLPFu', 'ktos@wypozyczalnia.local', 0, '2026-06-07 17:30:58'),
(4, 'inny', '$2y$10$VaJoaRcmCRihABgo54X5UuzatSmVD/.ajuVLdsixKy7z3b5LK8l3K', 'inny@wypozyczalnia.local', 0, '2026-06-07 17:32:49'),
(7, 'ouihabfdsiugbafs', '$2y$10$hPBp1rm1Wu68aLxiSEUPbuZp5h.KJGhpUPnxgGTWpurBSmL/092R2', 'oiansfpoiajbf@asoudfbgas', 0, '2026-06-08 19:59:34'),
(8, 'qwe', '$2y$10$dhFCZaEig/3.Rv2Q1up9hOJUEI6ogNyylwyTNkKuB5AbdH9mLqdjO', 'qwe@qwe', 0, '2026-06-08 20:12:32');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `wypozyczenia`
--

CREATE TABLE `wypozyczenia` (
  `id` int(11) NOT NULL,
  `uzytkownik_id` int(11) NOT NULL,
  `samochod_id` int(11) NOT NULL,
  `data_od` date NOT NULL,
  `data_do` date NOT NULL,
  `status` enum('oczekuje','zaakceptowana','odrzucona','zakonczona') NOT NULL DEFAULT 'oczekuje',
  `koszt_calkowity` decimal(10,2) NOT NULL,
  `data_zlozenia` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

--
-- Dumping data for table `wypozyczenia`
--

INSERT INTO `wypozyczenia` (`id`, `uzytkownik_id`, `samochod_id`, `data_od`, `data_do`, `status`, `koszt_calkowity`, `data_zlozenia`) VALUES
(6, 2, 16, '2026-06-09', '2026-06-12', 'oczekuje', 0.00, '2026-06-08 15:43:08'),
(7, 2, 15, '2026-06-23', '2026-06-25', 'odrzucona', 0.00, '2026-06-08 15:43:16'),
(8, 3, 16, '2026-06-29', '2026-07-04', 'zakonczona', 0.00, '2026-06-08 15:43:30'),
(9, 2, 16, '2026-07-08', '2026-07-24', 'zaakceptowana', 0.00, '2026-06-08 19:45:27'),
(10, 2, 16, '2026-08-03', '2026-08-12', 'odrzucona', 0.00, '2026-06-08 19:45:34'),
(11, 2, 15, '2026-06-09', '2026-06-11', 'oczekuje', 0.00, '2026-06-08 19:47:39'),
(12, 3, 35, '2026-06-16', '2026-06-17', 'zakonczona', 0.00, '2026-06-08 21:26:30');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `dane_uzytkownikow`
--
ALTER TABLE `dane_uzytkownikow`
  ADD PRIMARY KEY (`uzytkownik_id`),
  ADD UNIQUE KEY `pesel` (`pesel`);

--
-- Indeksy dla tabeli `kategorie`
--
ALTER TABLE `kategorie`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nazwa` (`nazwa`);

--
-- Indeksy dla tabeli `opinie`
--
ALTER TABLE `opinie`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uzytkownik_id` (`uzytkownik_id`),
  ADD KEY `samochod_id` (`samochod_id`);

--
-- Indeksy dla tabeli `samochody`
--
ALTER TABLE `samochody`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategoria_id` (`kategoria_id`);

--
-- Indeksy dla tabeli `ulubione`
--
ALTER TABLE `ulubione`
  ADD PRIMARY KEY (`uzytkownik_id`,`samochod_id`),
  ADD KEY `samochod_id` (`samochod_id`);

--
-- Indeksy dla tabeli `uzytkownicy`
--
ALTER TABLE `uzytkownicy`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeksy dla tabeli `wypozyczenia`
--
ALTER TABLE `wypozyczenia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uzytkownik_id` (`uzytkownik_id`),
  ADD KEY `samochod_id` (`samochod_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategorie`
--
ALTER TABLE `kategorie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `opinie`
--
ALTER TABLE `opinie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `samochody`
--
ALTER TABLE `samochody`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `uzytkownicy`
--
ALTER TABLE `uzytkownicy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `wypozyczenia`
--
ALTER TABLE `wypozyczenia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dane_uzytkownikow`
--
ALTER TABLE `dane_uzytkownikow`
  ADD CONSTRAINT `dane_uzytkownikow_ibfk_1` FOREIGN KEY (`uzytkownik_id`) REFERENCES `uzytkownicy` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `opinie`
--
ALTER TABLE `opinie`
  ADD CONSTRAINT `opinie_ibfk_1` FOREIGN KEY (`uzytkownik_id`) REFERENCES `uzytkownicy` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `opinie_ibfk_2` FOREIGN KEY (`samochod_id`) REFERENCES `samochody` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `samochody`
--
ALTER TABLE `samochody`
  ADD CONSTRAINT `samochody_ibfk_1` FOREIGN KEY (`kategoria_id`) REFERENCES `kategorie` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `ulubione`
--
ALTER TABLE `ulubione`
  ADD CONSTRAINT `ulubione_ibfk_1` FOREIGN KEY (`uzytkownik_id`) REFERENCES `uzytkownicy` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ulubione_ibfk_2` FOREIGN KEY (`samochod_id`) REFERENCES `samochody` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wypozyczenia`
--
ALTER TABLE `wypozyczenia`
  ADD CONSTRAINT `wypozyczenia_ibfk_1` FOREIGN KEY (`uzytkownik_id`) REFERENCES `uzytkownicy` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wypozyczenia_ibfk_2` FOREIGN KEY (`samochod_id`) REFERENCES `samochody` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
