-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2025 at 05:12 AM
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
-- Database: `sistem_manajemen_inventaris`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `ID` int(11) NOT NULL,
  `NAMA` varchar(255) NOT NULL,
  `STOK` int(11) NOT NULL,
  `HARGA` decimal(10,2) NOT NULL,
  `ID_KATEGORI` int(11) NOT NULL,
  `URUTAN` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`ID`, `NAMA`, `STOK`, `HARGA`, `ID_KATEGORI`, `URUTAN`) VALUES
(110101, 'Sari Roti Roti Tawar Gandum', 50, 22000.00, 1101, 1),
(110102, 'Garuda Kacang Telur 100G', 100, 10500.00, 1101, 2),
(110103, 'Silver Queen Chocolate Crispy 53g', 100, 21200.00, 1101, 3),
(110104, 'Indomie Instant Rawon Pedas Mercon', 100, 3100.00, 1101, 4),
(110105, 'Indomie Goreng', 100, 3100.00, 1101, 5),
(110106, 'Energen Cereal Instant Kurma', 100, 27200.00, 1101, 6),
(110107, 'Quaker Oatmeal Instant Merah 800G', 100, 54900.00, 1101, 7),
(110108, 'Soyjoy Kurma Nastar 30G', 100, 9900.00, 1101, 8),
(110109, 'Pocky Baked Cheesecake', 100, 10900.00, 1101, 9),
(110110, 'Lemonilo Chimi Cheese Burger', 100, 9500.00, 1101, 10);

--
-- Triggers `barang`
--
DELIMITER $$
CREATE TRIGGER `before_insert_barang` BEFORE INSERT ON `barang` FOR EACH ROW BEGIN
    DECLARE max_urut INT;

    -- Ambil urutan tertinggi untuk kategori yang sama
    SELECT IFNULL(MAX(URUTAN), 0) INTO max_urut
    FROM BARANG
    WHERE ID_KATEGORI = NEW.ID_KATEGORI;

    -- Tambah 1 untuk urutan baru
    SET NEW.URUTAN = max_urut + 1;

    -- Set ID barang menjadi: ID_KATEGORI * 100 + URUTAN
    SET NEW.ID = NEW.ID_KATEGORI * 100 + NEW.URUTAN;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `ID` int(11) NOT NULL,
  `TRANSAKSI_ID` int(11) DEFAULT NULL,
  `BARANG_ID` int(11) DEFAULT NULL,
  `JUMLAH` int(11) NOT NULL,
  `HARGA_SATUAN` decimal(12,2) DEFAULT NULL,
  `SUBTOTAL` decimal(12,2) GENERATED ALWAYS AS (`JUMLAH` * `HARGA_SATUAN`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `detail_transaksi`
--
DELIMITER $$
CREATE TRIGGER `before_insert_detail_transaksi` BEFORE INSERT ON `detail_transaksi` FOR EACH ROW BEGIN
    -- Ambil harga dari tabel barang dan simpan ke kolom harga_satuan
    SELECT harga INTO @harga_temp
    FROM barang
    WHERE id = NEW.barang_id;

    SET NEW.harga_satuan = @harga_temp;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `before_insert_detail_transaksi_check` BEFORE INSERT ON `detail_transaksi` FOR EACH ROW BEGIN
    DECLARE current_stok INT;

    SELECT stok INTO current_stok
    FROM barang
    WHERE id = NEW.barang_id;

    IF current_stok < NEW.jumlah THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Stok barang tidak mencukupi untuk transaksi ini.';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `ID` int(11) NOT NULL,
  `KATEGORI` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`ID`, `KATEGORI`) VALUES
(1101, 'Makanan'),
(1102, 'Dapur & Bahan Masakan'),
(1103, 'Minuman'),
(1104, 'Ibu & Anak'),
(1105, 'Kesehatan & Kebersihan'),
(1106, 'Kebutuhan Rumah'),
(1107, 'Kosmetik'),
(1108, 'Lainnya');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `ID` int(11) NOT NULL,
  `USER_ID` int(11) DEFAULT NULL,
  `TANGGAL` datetime DEFAULT current_timestamp(),
  `TOTAL` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `ID` int(11) NOT NULL,
  `USERNAME` varchar(50) NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `ROLE` enum('ADMIN','KASIR') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`ID`, `USERNAME`, `PASSWORD`, `ROLE`) VALUES
(1001, 'ADMIN', 'rahasia1', 'ADMIN'),
(1002, 'CASHIER', 'rahasia2', 'KASIR');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `ID_KATEGORI` (`ID_KATEGORI`);

--
-- Indexes for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `TRANSAKSI_ID` (`TRANSAKSI_ID`),
  ADD KEY `BARANG_ID` (`BARANG_ID`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `USER_ID` (`USER_ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `USERNAME` (`USERNAME`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1003;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_ibfk_1` FOREIGN KEY (`ID_KATEGORI`) REFERENCES `kategori` (`ID`);

--
-- Constraints for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`TRANSAKSI_ID`) REFERENCES `transaksi` (`ID`),
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`BARANG_ID`) REFERENCES `barang` (`ID`);

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`USER_ID`) REFERENCES `users` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
