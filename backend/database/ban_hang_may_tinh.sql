-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th3 12, 2026 lúc 05:06 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `ban_hang_may_tinh`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_don_hang`
--

CREATE TABLE `chi_tiet_don_hang` (
  `ma_chi_tiet` int(11) NOT NULL,
  `ma_don_hang` int(11) NOT NULL,
  `ma_san_pham` int(11) NOT NULL,
  `ten_san_pham` varchar(500) NOT NULL,
  `gia` decimal(15,2) NOT NULL,
  `so_luong` int(11) NOT NULL DEFAULT 1,
  `thanh_tien` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_don_hang`
--

INSERT INTO `chi_tiet_don_hang` (`ma_chi_tiet`, `ma_don_hang`, `ma_san_pham`, `ten_san_pham`, `gia`, `so_luong`, `thanh_tien`) VALUES
(1, 1, 2, 'Asus VivoBook 15 X1502', 14990000.00, 4, 59960000.00),
(2, 2, 27, 'Lenovo Legion 5 2025 Ryzen 7 RTX 4060', 90000.00, 1, 90000.00),
(3, 3, 12, 'MSI Katana 15 B13VGK', 33990000.00, 4, 135960000.00),
(4, 4, 7, 'Lenovo Legion 5 2025 Ryzen 7 RTX 4060', 29990000.00, 1, 29990000.00),
(5, 6, 7, 'Lenovo Legion 5 2025 Ryzen 7 RTX 4060', 29990000.00, 1, 29990000.00),
(6, 6, 27, 'Lenovo Legion 5 2025 Ryzen 7 RTX 4060', 90000.00, 1, 90000.00),
(7, 7, 27, 'Lenovo Legion 5 2025 Ryzen 7 RTX 4060', 90000.00, 1, 90000.00),
(8, 8, 27, 'Lenovo Legion 5 2025 Ryzen 7 RTX 4060', 90000.00, 1, 90000.00),
(9, 9, 27, 'Lenovo Legion 5 2025 Ryzen 7 RTX 4060', 90000.00, 1, 90000.00),
(10, 9, 16, 'Card màn hình Gigabyte RTX 5070 Gaming OC', 17990000.00, 1, 17990000.00),
(11, 10, 27, 'Lenovo Legion 5 2025 Ryzen 7 RTX 4060', 90000.00, 1, 90000.00),
(12, 11, 10, 'HP Omen 16 2025 Intel Core Ultra 7', 35990000.00, 6, 215940000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_gia`
--

CREATE TABLE `danh_gia` (
  `ma_danh_gia` int(11) NOT NULL,
  `ma_san_pham` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `so_sao` tinyint(4) NOT NULL CHECK (`so_sao` >= 1 and `so_sao` <= 5),
  `binh_luan` text DEFAULT NULL,
  `trang_thai` tinyint(1) DEFAULT 1,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_muc`
--

CREATE TABLE `danh_muc` (
  `ma_danh_muc` int(11) NOT NULL,
  `ten_danh_muc` varchar(255) NOT NULL,
  `duong_dan` varchar(255) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `ma_danh_muc_cha` int(11) DEFAULT NULL,
  `trang_thai` tinyint(1) DEFAULT 1,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp(),
  `ngay_cap_nhat` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danh_muc`
--

INSERT INTO `danh_muc` (`ma_danh_muc`, `ten_danh_muc`, `duong_dan`, `mo_ta`, `hinh_anh`, `ma_danh_muc_cha`, `trang_thai`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 'Laptop', 'laptop', 'Máy tính xách tay các loại', NULL, NULL, 1, '2026-02-28 02:54:16', '2026-02-28 02:54:16'),
(3, 'Linh kiện máy tính', 'linh-kien-may-tinh', 'Các linh kiện máy tính', NULL, NULL, 1, '2026-02-28 02:54:16', '2026-02-28 02:54:16'),
(4, 'Màn hình', 'man-hinh', 'Màn hình máy tính các loại', NULL, NULL, 1, '2026-02-28 02:54:16', '2026-02-28 02:54:16'),
(5, 'Bàn phím & Chuột', 'ban-phim-chuot', 'Bàn phím, chuột và phụ kiện', NULL, NULL, 1, '2026-02-28 02:54:16', '2026-02-28 02:54:16'),
(6, 'Phụ kiện', 'phu-kien', 'Phụ kiện máy tính khác', NULL, NULL, 1, '2026-02-28 02:54:16', '2026-02-28 02:54:16');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_hang`
--

CREATE TABLE `don_hang` (
  `ma_don_hang` int(11) NOT NULL,
  `ma_nguoi_dung` int(11) NOT NULL,
  `ma_don` varchar(50) NOT NULL,
  `ho_ten` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `dien_thoai` varchar(20) NOT NULL,
  `dia_chi` text NOT NULL,
  `ghi_chu` text DEFAULT NULL,
  `tam_tinh` decimal(15,2) NOT NULL DEFAULT 0.00,
  `phi_van_chuyen` decimal(15,2) DEFAULT 0.00,
  `giam_gia` decimal(15,2) DEFAULT 0.00,
  `tong_tien` decimal(15,2) NOT NULL DEFAULT 0.00,
  `phuong_thuc_thanh_toan` enum('tien_mat','chuyen_khoan','momo') DEFAULT 'tien_mat',
  `trang_thai_thanh_toan` enum('cho_thanh_toan','da_thanh_toan','hoan_tien') DEFAULT 'cho_thanh_toan',
  `trang_thai` enum('cho_xu_ly','da_xac_nhan','dang_giao','da_giao','da_huy') DEFAULT 'cho_xu_ly',
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp(),
  `ngay_cap_nhat` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `don_hang`
--

INSERT INTO `don_hang` (`ma_don_hang`, `ma_nguoi_dung`, `ma_don`, `ho_ten`, `email`, `dien_thoai`, `dia_chi`, `ghi_chu`, `tam_tinh`, `phi_van_chuyen`, `giam_gia`, `tong_tien`, `phuong_thuc_thanh_toan`, `trang_thai_thanh_toan`, `trang_thai`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 10, 'DH-20260228-98E735', 'Nguyễn Minh Hùng', '', '0329248046', 'Hà nội', '', 59960000.00, 0.00, 0.00, 59960000.00, 'chuyen_khoan', 'cho_thanh_toan', 'da_giao', '2026-02-28 03:08:25', '2026-02-28 03:32:46'),
(2, 10, 'DH-20260228-29E177', 'Nguyễn Minh Hùng', '', '032914804', 'admin@130225', '', 90000.00, 0.00, 0.00, 90000.00, 'tien_mat', 'cho_thanh_toan', 'da_xac_nhan', '2026-02-28 03:49:54', '2026-02-28 03:59:29'),
(3, 10, 'DH-20260228-1E7442', 'Nguyễn Minh Hùng', '', '032914804', 'hk', '', 135960000.00, 0.00, 0.00, 135960000.00, 'momo', 'cho_thanh_toan', 'cho_xu_ly', '2026-02-28 04:18:41', '2026-02-28 04:18:41'),
(4, 10, 'DH-20260228-F43EC1', 'Nguyễn Minh Hùng', '', '032914804', 'hn', '', 29990000.00, 0.00, 0.00, 29990000.00, 'chuyen_khoan', 'cho_thanh_toan', 'cho_xu_ly', '2026-02-28 04:42:39', '2026-02-28 04:42:39'),
(6, 10, 'DH-20260301-9CD61C', 'Nguyễn Minh Hùng', NULL, '032914804', 'jjjjj', NULL, 30080000.00, 0.00, 0.00, 30080000.00, 'tien_mat', 'cho_thanh_toan', 'cho_xu_ly', '2026-03-01 18:23:15', '2026-03-01 18:23:15'),
(7, 10, 'DH-20260301-3021F8', 'Nguyễn Minh Hùng', NULL, '032914804', 'ffff', NULL, 90000.00, 0.00, 0.00, 90000.00, 'tien_mat', 'cho_thanh_toan', 'cho_xu_ly', '2026-03-01 18:23:28', '2026-03-01 18:23:28'),
(8, 10, 'DH-20260301-A388A6', 'Nguyễn Minh Hùng', NULL, '032914804', 'gggg', NULL, 90000.00, 0.00, 0.00, 90000.00, 'chuyen_khoan', 'cho_thanh_toan', 'da_giao', '2026-03-01 18:36:49', '2026-03-01 18:39:36'),
(9, 10, 'DH-20260301-8245D8', 'Nguyễn Minh Hùng', NULL, '032914804', 'sds', NULL, 18080000.00, 0.00, 0.00, 18080000.00, 'chuyen_khoan', 'cho_thanh_toan', 'cho_xu_ly', '2026-03-01 19:22:09', '2026-03-01 19:22:09'),
(10, 10, 'DH-20260301-33A038', 'Nguyễn Minh Hùng', NULL, '032914804', 'gh', NULL, 90000.00, 0.00, 0.00, 90000.00, 'chuyen_khoan', 'cho_thanh_toan', 'cho_xu_ly', '2026-03-01 19:44:55', '2026-03-01 19:44:55'),
(11, 10, 'DH-20260301-EF0D68', 'Nguyễn Minh Hùng', NULL, '032914804', 'hhhhh', NULL, 215940000.00, 0.00, 0.00, 215940000.00, 'tien_mat', 'cho_thanh_toan', 'cho_xu_ly', '2026-03-01 20:07:05', '2026-03-01 20:07:05');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoi_dung`
--

CREATE TABLE `nguoi_dung` (
  `ma_nguoi_dung` int(11) NOT NULL,
  `ho_ten` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `dien_thoai` varchar(20) DEFAULT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `dia_chi` text DEFAULT NULL,
  `anh_dai_dien` varchar(255) DEFAULT NULL,
  `vai_tro` enum('quan_tri','khach_hang') DEFAULT 'khach_hang',
  `trang_thai` tinyint(1) DEFAULT 1,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp(),
  `ngay_cap_nhat` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nguoi_dung`
--

INSERT INTO `nguoi_dung` (`ma_nguoi_dung`, `ho_ten`, `email`, `dien_thoai`, `mat_khau`, `dia_chi`, `anh_dai_dien`, `vai_tro`, `trang_thai`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 'Quản Trị Viên', '', '0123456789', '$2b$10$AM8jI6R1SN7pPAfk86cA3eurbw.n80mLc3VWxx.oq57eJbNmB4cq2', NULL, NULL, 'quan_tri', 1, '2026-02-28 02:54:16', '2026-03-02 01:41:20'),
(5, 'Nguyen Van A', 'vana@gmail.com', '0988111222', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ha Noi', NULL, 'khach_hang', 1, '2026-02-28 02:56:11', '2026-02-28 02:56:11'),
(6, 'Tran Thi B', 'thib@gmail.com', '0977333444', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ho Chi Minh', NULL, 'khach_hang', 1, '2026-02-28 02:56:11', '2026-02-28 02:56:11'),
(10, 'Nguyễn Minh Hùng', 'nthung1302.jmpt@gmail.com', '032914804', '$2y$10$3cWn.SD3L/qsT0YFUQ5XP.wW0LCICDNhctx6YUkVdRrWs1DHbBZUK', NULL, NULL, 'quan_tri', 1, '2026-02-28 03:07:26', '2026-02-28 03:15:19');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `san_pham`
--

CREATE TABLE `san_pham` (
  `ma_san_pham` int(11) NOT NULL,
  `ma_danh_muc` int(11) NOT NULL,
  `ma_thuong_hieu` int(11) DEFAULT NULL,
  `ten_san_pham` varchar(500) NOT NULL,
  `duong_dan` varchar(500) NOT NULL,
  `ma_sku` varchar(100) DEFAULT NULL,
  `mo_ta` text DEFAULT NULL,
  `thong_so_ky_thuat` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`thong_so_ky_thuat`)),
  `gia` decimal(15,2) NOT NULL DEFAULT 0.00,
  `gia_khuyen_mai` decimal(15,2) DEFAULT NULL,
  `so_luong` int(11) NOT NULL DEFAULT 0,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `danh_sach_anh` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`danh_sach_anh`)),
  `noi_bat` tinyint(1) DEFAULT 0,
  `trang_thai` tinyint(1) DEFAULT 1,
  `luot_xem` int(11) DEFAULT 0,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp(),
  `ngay_cap_nhat` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `san_pham`
--

INSERT INTO `san_pham` (`ma_san_pham`, `ma_danh_muc`, `ma_thuong_hieu`, `ten_san_pham`, `duong_dan`, `ma_sku`, `mo_ta`, `thong_so_ky_thuat`, `gia`, `gia_khuyen_mai`, `so_luong`, `hinh_anh`, `danh_sach_anh`, `noi_bat`, `trang_thai`, `luot_xem`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 1, 1, 'Dell Inspiron 15 3520', 'dell-inspiron-15-3520', 'DELL-3520', 'Laptop Dell Inspiron 15 3520 - Intel Core i5-1235U, RAM 8GB, SSD 256GB, 15.6\" FHD', NULL, 15990000.00, 14490000.00, 50, 'dell-inspiron-15.jpg', NULL, 1, 1, 0, '2026-02-28 02:54:16', '2026-03-01 20:06:31'),
(2, 1, 4, 'Asus VivoBook 15 X1502', 'asus-vivobook-15-x1502', 'ASUS-X1502', 'Laptop Asus VivoBook 15 - AMD Ryzen 5 7530U, RAM 8GB, SSD 512GB, 15.6\" FHD', NULL, 14990000.00, NULL, 26, 'asus-vivobook-15.jpg', NULL, 1, 1, 1, '2026-02-28 02:54:16', '2026-03-01 20:06:31'),
(3, 1, 7, 'MacBook Air M2 2022', 'macbook-air-m2-2022', 'MBA-M2-2022', 'Apple MacBook Air M2 - Chip M2, RAM 8GB, SSD 256GB, 13.6\" Liquid Retina', NULL, 27990000.00, 25990000.00, 20, 'macbook-air-m2.jpg', NULL, 1, 1, 0, '2026-02-28 02:54:16', '2026-03-01 20:06:31'),
(4, 3, 8, 'Card màn hình Gigabyte RTX 4060', 'card-man-hinh-gigabyte-rtx-4060', 'GIG-RTX4060', 'Gigabyte GeForce RTX 4060 Eagle OC 8GB GDDR6', NULL, 8990000.00, NULL, 15, 'gigabyte-rtx4060.jpg', NULL, 1, 1, 0, '2026-02-28 02:54:16', '2026-03-01 20:06:31'),
(5, 4, 1, 'Màn hình Dell S2422HG 24 inch', 'man-hinh-dell-s2422hg', 'DELL-S2422HG', 'Màn hình Dell S2422HG 24\" FHD 165Hz Curved Gaming', NULL, 4990000.00, 4290000.00, 25, 'dell-monitor-s2422.jpg', NULL, 0, 1, 0, '2026-02-28 02:54:16', '2026-03-01 20:06:31'),
(7, 1, 3, 'Lenovo Legion 5 2025 Ryzen 7 RTX 4060', 'lenovo-legion-5-2025-ryzen7-rtx4060', 'LEN-LEG5-25', 'Laptop gaming Lenovo Legion 5 - Ryzen 7 7840HS, RTX 4060 8GB, RAM 16GB, SSD 1TB, 16\" WQXGA 165Hz', NULL, 32990000.00, 29990000.00, 16, 'lenovo-legion5.jpg', NULL, 1, 1, 5, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(8, 1, 4, 'Asus TUF Gaming A15 FA507XI', 'asus-tuf-a15-fa507xi', 'ASUS-FA507XI', 'Asus TUF A15 - Ryzen 9 8945HS, RTX 4070 8GB, RAM 32GB DDR5, SSD 1TB, 15.6\" FHD 144Hz', NULL, 39990000.00, 36990000.00, 12, 'asus-tuf-a15.jpg', NULL, 1, 1, 1, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(9, 1, 5, 'Acer Nitro V ANV15-51-2025', 'acer-nitro-v-anv15-51', 'ACER-NV15-51', 'Acer Nitro V - Intel Core i7-13620H, RTX 4050 6GB, RAM 16GB, SSD 512GB, 15.6\" FHD 144Hz', NULL, 24990000.00, 22990000.00, 25, 'acer-nitro-v.jpg', NULL, 0, 1, 0, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(10, 1, 2, 'HP Omen 16 2025 Intel Core Ultra 7', 'hp-omen-16-2025-ultra7', 'HP-OMEN16-25', 'HP Omen 16 - Intel Core Ultra 7 155H, RTX 4060, RAM 16GB, SSD 1TB, 16.1\" WQXGA 165Hz', NULL, 35990000.00, NULL, 9, 'hp-omen-16.jpg', NULL, 1, 1, 4, '2026-02-28 03:03:19', '2026-03-01 20:07:05'),
(11, 1, 7, 'MacBook Pro 14 M4 2025', 'macbook-pro-14-m4-2025', 'MBP-M4-14', 'Apple MacBook Pro 14\" M4 Pro, RAM 24GB, SSD 1TB, Liquid Retina XDR', NULL, 55990000.00, 52990000.00, 8, 'macbook-pro-m4.jpg', NULL, 1, 1, 2, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(12, 1, 6, 'MSI Katana 15 B13VGK', 'msi-katana-15-b13vgk', 'MSI-K15-B13', 'MSI Katana 15 - i7-13620H, RTX 4070 8GB, RAM 16GB, SSD 1TB, 15.6\" FHD 144Hz', NULL, 36990000.00, 33990000.00, 6, 'msi-katana-15.jpg', NULL, 1, 1, 0, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(16, 3, 8, 'Card màn hình Gigabyte RTX 5070 Gaming OC', 'vga-gigabyte-rtx5070', 'GIG-RTX5070', 'Gigabyte GeForce RTX 5070 Gaming OC 12GB GDDR7', NULL, 18990000.00, 17990000.00, 19, 'gigabyte-rtx5070.jpg', NULL, 1, 1, 6, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(17, 3, NULL, 'RAM Kingston Fury Beast 32GB DDR5 6000MHz', 'ram-kingston-32gb-ddr5', 'KING-32GB-DDR5', 'RAM 32GB (2x16GB) DDR5 6000MHz CL36', NULL, 5200000.00, NULL, 100, 'ram-kingston-32gb.jpg', NULL, 1, 1, 0, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(18, 3, NULL, 'SSD WD Black SN850X 2TB NVMe', 'ssd-wd-2tb-sn850x', 'WD-2TB-SN850X', 'Ổ cứng SSD WD Black SN850X 2TB PCIe Gen4', NULL, 4500000.00, 4200000.00, 50, 'ssd-wd-2tb.jpg', NULL, 1, 1, 0, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(19, 3, NULL, 'CPU AMD Ryzen 7 9700X', 'cpu-ryzen7-9700x', 'AMD-R7-9700X', 'CPU AMD Ryzen 7 9700X 8 nhân 16 luồng', NULL, 9350000.00, NULL, 30, 'cpu-ryzen7-9700x.jpg', NULL, 0, 1, 0, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(20, 4, 9, 'Màn hình Samsung Odyssey G6 27\" OLED', 'man-hinh-samsung-odyssey-g6', 'SAM-G6-27OLED', 'Màn hình Samsung Odyssey OLED G6 27\" 2K 360Hz QD-OLED', NULL, 16990000.00, 15990000.00, 15, 'samsung-odyssey-g6.jpg', NULL, 1, 1, 0, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(21, 4, 10, 'Màn hình LG UltraGear 27GP950 4K', 'man-hinh-lg-27gp950', 'LG-27GP950', 'LG UltraGear 27\" 4K 144Hz Nano IPS', NULL, 11990000.00, 10990000.00, 20, 'lg-ultragear-27.jpg', NULL, 1, 1, 0, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(22, 4, 1, 'Màn hình Dell Alienware AW2725DF 27\" OLED', 'man-hinh-dell-aw2725df', 'DELL-AW2725', 'Dell Alienware 27\" OLED 2K 360Hz', NULL, 18990000.00, NULL, 10, 'dell-alienware-aw27.jpg', NULL, 1, 1, 0, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(23, 5, 4, 'Bàn phím Asus ROG Strix Scope II 96 Wireless', 'ban-phim-asus-rog-scope-ii', 'ASUS-SCOPEII', 'Bàn phím cơ không dây Asus ROG Strix Scope II 96% RGB', NULL, 4490000.00, 3990000.00, 40, 'asus-rog-scope2.jpg', NULL, 1, 1, 0, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(24, 5, NULL, 'Chuột Logitech G Pro X Superlight 2', 'chuot-logitech-gpro-x2', 'LOG-GPX2', 'Chuột không dây Logitech G Pro X Superlight 2', NULL, 3490000.00, NULL, 60, 'logitech-gpro-x2.jpg', NULL, 1, 1, 0, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(25, 6, NULL, 'Tai nghe Corsair Virtuoso RGB Wireless', 'tai-nghe-corsair-virtuoso', 'COR-VIRTUOSO', 'Tai nghe không dây Corsair Virtuoso RGB SE', NULL, 5490000.00, 4990000.00, 25, 'corsair-virtuoso.jpg', NULL, 0, 1, 0, '2026-02-28 03:03:19', '2026-03-01 20:06:31'),
(27, 5, 5, 'Lenovo Legion 5 2025 Ryzen 7 RTX 4060', 'lenovo-legion-5-2025-ryzen-7-rtx-4060', NULL, '32', NULL, 1200000.00, 90000.00, 794, 'lenovo-legion5.jpg', NULL, 0, 1, 33, '2026-02-28 03:37:42', '2026-03-02 01:57:21');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thuong_hieu`
--

CREATE TABLE `thuong_hieu` (
  `ma_thuong_hieu` int(11) NOT NULL,
  `ten_thuong_hieu` varchar(255) NOT NULL,
  `duong_dan` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `trang_thai` tinyint(1) DEFAULT 1,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `thuong_hieu`
--

INSERT INTO `thuong_hieu` (`ma_thuong_hieu`, `ten_thuong_hieu`, `duong_dan`, `logo`, `trang_thai`, `ngay_tao`) VALUES
(1, 'Dell', 'dell', NULL, 1, '2026-02-28 02:54:16'),
(2, 'HP', 'hp', NULL, 1, '2026-02-28 02:54:16'),
(3, 'Lenovo', 'lenovo', NULL, 1, '2026-02-28 02:54:16'),
(4, 'Asus', 'asus', NULL, 1, '2026-02-28 02:54:16'),
(5, 'Acer', 'acer', NULL, 1, '2026-02-28 02:54:16'),
(6, 'MSI', 'msi', NULL, 1, '2026-02-28 02:54:16'),
(7, 'Apple', 'apple', NULL, 1, '2026-02-28 02:54:16'),
(8, 'Gigabyte', 'gigabyte', NULL, 1, '2026-02-28 02:54:16'),
(9, 'Samsung', 'samsung', NULL, 1, '2026-02-28 02:54:16'),
(10, 'LG', 'lg', NULL, 1, '2026-02-28 02:54:16'),
(11, 'NVIDIA', 'nvidia', NULL, 1, '2026-02-28 03:03:19'),
(12, 'Kingston', 'kingston', NULL, 1, '2026-02-28 03:03:19'),
(13, 'Corsair', 'corsair', NULL, 1, '2026-02-28 03:03:19'),
(14, 'Western Digital', 'wd', NULL, 1, '2026-02-28 03:03:19');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  ADD PRIMARY KEY (`ma_chi_tiet`),
  ADD KEY `ma_don_hang` (`ma_don_hang`),
  ADD KEY `ma_san_pham` (`ma_san_pham`);

--
-- Chỉ mục cho bảng `danh_gia`
--
ALTER TABLE `danh_gia`
  ADD PRIMARY KEY (`ma_danh_gia`),
  ADD KEY `ma_san_pham` (`ma_san_pham`),
  ADD KEY `ma_nguoi_dung` (`ma_nguoi_dung`);

--
-- Chỉ mục cho bảng `danh_muc`
--
ALTER TABLE `danh_muc`
  ADD PRIMARY KEY (`ma_danh_muc`),
  ADD UNIQUE KEY `duong_dan` (`duong_dan`),
  ADD KEY `ma_danh_muc_cha` (`ma_danh_muc_cha`);

--
-- Chỉ mục cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  ADD PRIMARY KEY (`ma_don_hang`),
  ADD UNIQUE KEY `ma_don` (`ma_don`),
  ADD KEY `ma_nguoi_dung` (`ma_nguoi_dung`);

--
-- Chỉ mục cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD PRIMARY KEY (`ma_nguoi_dung`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `san_pham`
--
ALTER TABLE `san_pham`
  ADD PRIMARY KEY (`ma_san_pham`),
  ADD UNIQUE KEY `duong_dan` (`duong_dan`),
  ADD UNIQUE KEY `ma_sku` (`ma_sku`),
  ADD KEY `ma_danh_muc` (`ma_danh_muc`),
  ADD KEY `ma_thuong_hieu` (`ma_thuong_hieu`);

--
-- Chỉ mục cho bảng `thuong_hieu`
--
ALTER TABLE `thuong_hieu`
  ADD PRIMARY KEY (`ma_thuong_hieu`),
  ADD UNIQUE KEY `duong_dan` (`duong_dan`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  MODIFY `ma_chi_tiet` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `danh_gia`
--
ALTER TABLE `danh_gia`
  MODIFY `ma_danh_gia` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `danh_muc`
--
ALTER TABLE `danh_muc`
  MODIFY `ma_danh_muc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  MODIFY `ma_don_hang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  MODIFY `ma_nguoi_dung` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `san_pham`
--
ALTER TABLE `san_pham`
  MODIFY `ma_san_pham` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT cho bảng `thuong_hieu`
--
ALTER TABLE `thuong_hieu`
  MODIFY `ma_thuong_hieu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  ADD CONSTRAINT `chi_tiet_don_hang_ibfk_1` FOREIGN KEY (`ma_don_hang`) REFERENCES `don_hang` (`ma_don_hang`) ON DELETE CASCADE,
  ADD CONSTRAINT `chi_tiet_don_hang_ibfk_2` FOREIGN KEY (`ma_san_pham`) REFERENCES `san_pham` (`ma_san_pham`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `danh_gia`
--
ALTER TABLE `danh_gia`
  ADD CONSTRAINT `danh_gia_ibfk_1` FOREIGN KEY (`ma_san_pham`) REFERENCES `san_pham` (`ma_san_pham`) ON DELETE CASCADE,
  ADD CONSTRAINT `danh_gia_ibfk_2` FOREIGN KEY (`ma_nguoi_dung`) REFERENCES `nguoi_dung` (`ma_nguoi_dung`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `danh_muc`
--
ALTER TABLE `danh_muc`
  ADD CONSTRAINT `danh_muc_ibfk_1` FOREIGN KEY (`ma_danh_muc_cha`) REFERENCES `danh_muc` (`ma_danh_muc`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  ADD CONSTRAINT `don_hang_ibfk_1` FOREIGN KEY (`ma_nguoi_dung`) REFERENCES `nguoi_dung` (`ma_nguoi_dung`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `san_pham`
--
ALTER TABLE `san_pham`
  ADD CONSTRAINT `san_pham_ibfk_1` FOREIGN KEY (`ma_danh_muc`) REFERENCES `danh_muc` (`ma_danh_muc`) ON DELETE CASCADE,
  ADD CONSTRAINT `san_pham_ibfk_2` FOREIGN KEY (`ma_thuong_hieu`) REFERENCES `thuong_hieu` (`ma_thuong_hieu`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
