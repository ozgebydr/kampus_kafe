-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Anamakine: localhost:3306
-- Üretim Zamanı: 29 Ara 2026, 16:41:55
-- Sunucu sürümü: 11.4.14-MariaDB
-- PHP Sürümü: 8.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `ozg3e1drsite_kampuskafe`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `hareketler`
--

CREATE TABLE `hareketler` (
  `id` int(11) NOT NULL,
  `kart_id` int(11) NOT NULL,
  `kasiyer_id` int(11) NOT NULL,
  `aciklama` varchar(150) NOT NULL,
  `tutar` decimal(12,2) NOT NULL,
  `kalan` decimal(12,2) NOT NULL,
  `tarih` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kartlar`
--

CREATE TABLE `kartlar` (
  `id` int(11) NOT NULL,
  `uye_id` int(11) NOT NULL,
  `bakiye` decimal(12,2) NOT NULL DEFAULT 0.00 CHECK (`bakiye` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `urunler`
--

CREATE TABLE `urunler` (
  `id` int(11) NOT NULL,
  `ad` varchar(100) NOT NULL,
  `fiyat` decimal(10,2) NOT NULL CHECK (`fiyat` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `urunler`
--

INSERT INTO `urunler` (`id`, `ad`, `fiyat`) VALUES
(1, 'Tost', 75.00),
(2, 'Çay', 20.00),
(3, 'Hamburger', 120.00),
(4, 'Kahve', 45.00),
(5, 'Su', 10.00),
(6, 'Sandviç', 65.00);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `uyeler`
--

CREATE TABLE `uyeler` (
  `id` int(11) NOT NULL,
  `ad` varchar(100) NOT NULL,
  `ogrenci_no` varchar(30) DEFAULT NULL,
  `email` varchar(190) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  `rol` enum('ogrenci','kasiyer') NOT NULL DEFAULT 'ogrenci'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `hareketler`
--
ALTER TABLE `hareketler`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kart_id` (`kart_id`),
  ADD KEY `kasiyer_id` (`kasiyer_id`);

--
-- Tablo için indeksler `kartlar`
--
ALTER TABLE `kartlar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uye_id` (`uye_id`);

--
-- Tablo için indeksler `urunler`
--
ALTER TABLE `urunler`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `uyeler`
--
ALTER TABLE `uyeler`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `ogrenci_no` (`ogrenci_no`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `hareketler`
--
ALTER TABLE `hareketler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `kartlar`
--
ALTER TABLE `kartlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `urunler`
--
ALTER TABLE `urunler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Tablo için AUTO_INCREMENT değeri `uyeler`
--
ALTER TABLE `uyeler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `hareketler`
--
ALTER TABLE `hareketler`
  ADD CONSTRAINT `hareketler_ibfk_1` FOREIGN KEY (`kart_id`) REFERENCES `kartlar` (`id`),
  ADD CONSTRAINT `hareketler_ibfk_2` FOREIGN KEY (`kasiyer_id`) REFERENCES `uyeler` (`id`);

--
-- Tablo kısıtlamaları `kartlar`
--
ALTER TABLE `kartlar`
  ADD CONSTRAINT `kartlar_ibfk_1` FOREIGN KEY (`uye_id`) REFERENCES `uyeler` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
