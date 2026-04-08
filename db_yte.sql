-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 11, 2026 at 07:13 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_yte`
--

-- --------------------------------------------------------

--
-- Table structure for table `chitiet_donthuoc`
--

DROP TABLE IF EXISTS `chitiet_donthuoc`;
CREATE TABLE IF NOT EXISTS `chitiet_donthuoc` (
  `id` int NOT NULL AUTO_INCREMENT,
  `donthuoc_id` int NOT NULL,
  `thuoc_id` int NOT NULL,
  `so_luong` int DEFAULT '1',
  `cach_dung` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `donthuoc_id` (`donthuoc_id`),
  KEY `thuoc_id` (`thuoc_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chitiet_donthuoc`
--

INSERT INTO `chitiet_donthuoc` (`id`, `donthuoc_id`, `thuoc_id`, `so_luong`, `cach_dung`) VALUES
(1, 1, 1, 2, 'Ngày 2 lần'),
(2, 1, 3, 1, 'Ngày 1 lần');

-- --------------------------------------------------------

--
-- Table structure for table `chuyenkhoa`
--

DROP TABLE IF EXISTS `chuyenkhoa`;
CREATE TABLE IF NOT EXISTS `chuyenkhoa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ten` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mo_ta` text COLLATE utf8mb4_unicode_ci,
  `phong` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chuyenkhoa`
--

INSERT INTO `chuyenkhoa` (`id`, `ten`, `mo_ta`, `phong`) VALUES
(1, 'Tim mạch', 'Chẩn đoán và điều trị bệnh tim', 'Phòng 101'),
(2, 'Nhi khoa', 'Khám cho trẻ em', 'Phòng 201'),
(3, 'Da liễu', 'Bệnh về da', 'Phòng 301'),
(4, 'Nội khoa', 'Khám tổng quát', 'Phòng 401');

-- --------------------------------------------------------

--
-- Table structure for table `donthuoc`
--

DROP TABLE IF EXISTS `donthuoc`;
CREATE TABLE IF NOT EXISTS `donthuoc` (
  `id` int NOT NULL AUTO_INCREMENT,
  `hosobenhan_id` int NOT NULL,
  `patient_id` int NOT NULL,
  `doctor_id` int NOT NULL,
  `loi_dan` text COLLATE utf8mb4_unicode_ci,
  `trang_thai` enum('pending','dispensed') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `ngay_ke` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `hosobenhan_id` (`hosobenhan_id`),
  KEY `patient_id` (`patient_id`),
  KEY `doctor_id` (`doctor_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `donthuoc`
--

INSERT INTO `donthuoc` (`id`, `hosobenhan_id`, `patient_id`, `doctor_id`, `loi_dan`, `trang_thai`, `ngay_ke`) VALUES
(1, 1, 5, 2, 'Uống sau ăn', 'dispensed', '2026-03-10 22:21:01');

-- --------------------------------------------------------

--
-- Table structure for table `hoadon`
--

DROP TABLE IF EXISTS `hoadon`;
CREATE TABLE IF NOT EXISTS `hoadon` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ma_hd` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `patient_id` int NOT NULL,
  `lichhen_id` int DEFAULT NULL,
  `tien_kham` decimal(12,2) DEFAULT '0.00',
  `tien_thuoc` decimal(12,2) DEFAULT '0.00',
  `tong_tien` decimal(12,2) DEFAULT '0.00',
  `phuong_thuc` enum('cash','transfer','card') COLLATE utf8mb4_unicode_ci DEFAULT 'cash',
  `trang_thai` enum('pending','paid','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `ngay_tao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ma_hd` (`ma_hd`),
  KEY `patient_id` (`patient_id`),
  KEY `lichhen_id` (`lichhen_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hoadon`
--

INSERT INTO `hoadon` (`id`, `ma_hd`, `patient_id`, `lichhen_id`, `tien_kham`, `tien_thuoc`, `tong_tien`, `phuong_thuc`, `trang_thai`, `ngay_tao`) VALUES
(1, 'HD001', 5, 1, 200000.00, 50000.00, 250000.00, 'cash', 'paid', '2026-03-10 22:21:01'),
(2, 'HD002', 6, 2, 150000.00, 40000.00, 190000.00, 'transfer', 'paid', '2026-03-10 22:21:01');

-- --------------------------------------------------------

--
-- Table structure for table `hosobenhan`
--

DROP TABLE IF EXISTS `hosobenhan`;
CREATE TABLE IF NOT EXISTS `hosobenhan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lichhen_id` int DEFAULT NULL,
  `patient_id` int NOT NULL,
  `doctor_id` int NOT NULL,
  `trieu_chung` text COLLATE utf8mb4_unicode_ci,
  `chan_doan` text COLLATE utf8mb4_unicode_ci,
  `ket_qua` text COLLATE utf8mb4_unicode_ci,
  `ghi_chu` text COLLATE utf8mb4_unicode_ci,
  `ngay_kham` date NOT NULL,
  `ngay_tao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `doctor_id` (`doctor_id`),
  KEY `lichhen_id` (`lichhen_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hosobenhan`
--

INSERT INTO `hosobenhan` (`id`, `lichhen_id`, `patient_id`, `doctor_id`, `trieu_chung`, `chan_doan`, `ket_qua`, `ghi_chu`, `ngay_kham`, `ngay_tao`) VALUES
(1, 1, 5, 2, 'Đau đầu, chóng mặt', 'Tăng huyết áp', 'Huyết áp 145/90', NULL, '2026-03-10', '2026-03-10 22:21:00'),
(2, 2, 6, 3, 'Sốt 38 độ', 'Cảm cúm', 'Ổn định', NULL, '2026-03-10', '2026-03-10 22:21:00');

-- --------------------------------------------------------

--
-- Table structure for table `lichhen`
--

DROP TABLE IF EXISTS `lichhen`;
CREATE TABLE IF NOT EXISTS `lichhen` (
  `id` int NOT NULL AUTO_INCREMENT,
  `patient_id` int NOT NULL,
  `doctor_id` int NOT NULL,
  `chuyenkhoa_id` int DEFAULT NULL,
  `ngay_hen` date NOT NULL,
  `gio_hen` time NOT NULL,
  `ly_do` text COLLATE utf8mb4_unicode_ci,
  `trang_thai` enum('waiting','confirmed','examining','done','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'waiting',
  `ghi_chu` text COLLATE utf8mb4_unicode_ci,
  `ngay_tao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `doctor_id` (`doctor_id`),
  KEY `chuyenkhoa_id` (`chuyenkhoa_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lichhen`
--

INSERT INTO `lichhen` (`id`, `patient_id`, `doctor_id`, `chuyenkhoa_id`, `ngay_hen`, `gio_hen`, `ly_do`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES
(1, 5, 2, 1, '2026-03-10', '08:00:00', 'Tái khám huyết áp', 'done', NULL, '2026-03-10 22:21:00'),
(2, 6, 3, 2, '2026-03-10', '09:30:00', 'Khám sốt', 'done', NULL, '2026-03-10 22:21:00'),
(3, 5, 2, 1, '2026-03-15', '09:00:00', 'Kiểm tra huyết áp', 'confirmed', NULL, '2026-03-10 22:21:00');

-- --------------------------------------------------------

--
-- Table structure for table `nguoidung`
--

DROP TABLE IF EXISTS `nguoidung`;
CREATE TABLE IF NOT EXISTS `nguoidung` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ho_ten` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mat_khau` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vai_tro` enum('admin','doctor','patient') COLLATE utf8mb4_unicode_ci DEFAULT 'patient',
  `dien_thoai` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ngay_sinh` date DEFAULT NULL,
  `gioi_tinh` enum('Nam','Nữ','Khác') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dia_chi` text COLLATE utf8mb4_unicode_ci,
  `chuyen_khoa` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trang_thai` enum('active','locked') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `ngay_tao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nguoidung`
--

INSERT INTO `nguoidung` (`id`, `ho_ten`, `email`, `mat_khau`, `vai_tro`, `dien_thoai`, `ngay_sinh`, `gioi_tinh`, `dia_chi`, `chuyen_khoa`, `trang_thai`, `ngay_tao`) VALUES
(1, 'Nguyễn Admin', 'admin@yte.vn', 'admin123', 'admin', '0900000001', '1980-01-01', 'Nam', 'Hà Nội', NULL, 'active', '2026-03-10 22:21:00'),
(2, 'Dr. Nguyễn Văn A', 'doctor@yte.vn', 'doctor123', 'doctor', '0900000002', '1975-05-10', 'Nam', 'Hà Nội', 'Tim mạch', 'active', '2026-03-10 22:21:00'),
(3, 'Dr. Trần Thị B', 'drb@yte.vn', 'doctor123', 'doctor', '0900000003', '1980-08-22', 'Nữ', 'Hà Nội', 'Nhi khoa', 'active', '2026-03-10 22:21:00'),
(4, 'Dr. Lê Văn C', 'drc@yte.vn', 'doctor123', 'doctor', '0900000004', '1978-03-15', 'Nam', 'Hà Nội', 'Da liễu', 'active', '2026-03-10 22:21:00'),
(5, 'Nguyễn Thị Lan', 'patient@yte.vn', 'patient123', 'patient', '0901234567', '1985-05-15', 'Nữ', 'Hà Nội', NULL, 'active', '2026-03-10 22:21:00'),
(6, 'Trần Văn Minh', 'minh@gmail.com', 'patient123', 'patient', '0912345678', '1990-08-22', 'Nam', 'Hồ Chí Minh', NULL, 'active', '2026-03-10 22:21:00');

-- --------------------------------------------------------

--
-- Table structure for table `thuoc`
--

DROP TABLE IF EXISTS `thuoc`;
CREATE TABLE IF NOT EXISTS `thuoc` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ma_thuoc` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ten_thuoc` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `loai` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `don_vi` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gia_nhap` decimal(12,2) DEFAULT '0.00',
  `gia_ban` decimal(12,2) DEFAULT '0.00',
  `ton_kho` int DEFAULT '0',
  `han_su_dung` date DEFAULT NULL,
  `trang_thai` enum('ok','low','empty') COLLATE utf8mb4_unicode_ci DEFAULT 'ok',
  PRIMARY KEY (`id`),
  UNIQUE KEY `ma_thuoc` (`ma_thuoc`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `thuoc`
--

INSERT INTO `thuoc` (`id`, `ma_thuoc`, `ten_thuoc`, `loai`, `don_vi`, `gia_nhap`, `gia_ban`, `ton_kho`, `han_su_dung`, `trang_thai`) VALUES
(1, 'T001', 'Paracetamol 500mg', 'Giảm đau', 'Hộp', 2500.00, 5000.00, 20, '2026-12-31', 'ok'),
(2, 'T002', 'Amoxicillin 250mg', 'Kháng sinh', 'Hộp', 8000.00, 15000.00, 30, '2027-06-30', 'ok'),
(3, 'T003', 'Vitamin C', 'Bổ sung', 'Hộp', 5000.00, 12000.00, 50, '2027-05-20', 'ok');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chitiet_donthuoc`
--
ALTER TABLE `chitiet_donthuoc`
  ADD CONSTRAINT `chitiet_donthuoc_ibfk_1` FOREIGN KEY (`donthuoc_id`) REFERENCES `donthuoc` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chitiet_donthuoc_ibfk_2` FOREIGN KEY (`thuoc_id`) REFERENCES `thuoc` (`id`);

--
-- Constraints for table `donthuoc`
--
ALTER TABLE `donthuoc`
  ADD CONSTRAINT `donthuoc_ibfk_1` FOREIGN KEY (`hosobenhan_id`) REFERENCES `hosobenhan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `donthuoc_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `nguoidung` (`id`),
  ADD CONSTRAINT `donthuoc_ibfk_3` FOREIGN KEY (`doctor_id`) REFERENCES `nguoidung` (`id`);

--
-- Constraints for table `hoadon`
--
ALTER TABLE `hoadon`
  ADD CONSTRAINT `hoadon_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `nguoidung` (`id`),
  ADD CONSTRAINT `hoadon_ibfk_2` FOREIGN KEY (`lichhen_id`) REFERENCES `lichhen` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `hosobenhan`
--
ALTER TABLE `hosobenhan`
  ADD CONSTRAINT `hosobenhan_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `nguoidung` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hosobenhan_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `nguoidung` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hosobenhan_ibfk_3` FOREIGN KEY (`lichhen_id`) REFERENCES `lichhen` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `lichhen`
--
ALTER TABLE `lichhen`
  ADD CONSTRAINT `lichhen_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `nguoidung` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lichhen_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `nguoidung` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lichhen_ibfk_3` FOREIGN KEY (`chuyenkhoa_id`) REFERENCES `chuyenkhoa` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
