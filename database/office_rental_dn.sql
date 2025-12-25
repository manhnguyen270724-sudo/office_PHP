-- 1. TẠO DATABASE
-- DROP DATABASE IF EXISTS office_rental_dn;
CREATE DATABASE office_rental_dn CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE office_rental_dn;

-- 2. TẠO BẢNG USERS (Quản trị viên & Nhân viên)
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','staff') COLLATE utf8mb4_unicode_ci DEFAULT 'staff',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu users
INSERT INTO `users` (`fullname`, `email`, `phone`, `password`, `role`) VALUES
('Nguyễn Quản Trị', 'admin@office.vn', '0905000001', '123456', 'admin'),
('Trần Sale 1', 'sale1@office.vn', '0905000002', '123456', 'staff'),
('Lê Sale 2', 'sale2@office.vn', '0905000003', '123456', 'staff');

-- 3. TẠO BẢNG LOẠI VĂN PHÒNG
CREATE TABLE `office_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu loại văn phòng
INSERT INTO `office_types` (`id`, `name`) VALUES
(1, 'Văn phòng Hạng A'),
(2, 'Văn phòng Hạng B'),
(3, 'Văn phòng Startup / Mini'),
(4, 'Coworking Space (Chỗ ngồi)');

-- 4. TẠO BẢNG VĂN PHÒNG (OFFICES)
CREATE TABLE `offices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `office_type_id` int(11) NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `district` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area` float NOT NULL COMMENT 'Diện tích m2',
  `price_month` decimal(15,2) NOT NULL COMMENT 'Giá thuê/tháng',
  `capacity` int(11) DEFAULT NULL COMMENT 'Sức chứa người',
  `floor` int(11) DEFAULT NULL,
  `facilities` text COLLATE utf8mb4_unicode_ci COMMENT 'Tiện ích',
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT '0',
  `status` enum('available','occupied') COLLATE utf8mb4_unicode_ci DEFAULT 'available',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_office_type` (`office_type_id`),
  KEY `idx_office_district` (`district`),
  CONSTRAINT `fk_office_type` FOREIGN KEY (`office_type_id`) REFERENCES `office_types` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu văn phòng
INSERT INTO `offices` (`name`, `office_type_id`, `address`, `district`, `area`, `price_month`, `capacity`, `floor`, `facilities`, `description`, `image`, `is_featured`, `status`) VALUES
('Văn phòng Green Plaza', 1, '23 Thái Phiên', 'Hải Châu', 80, 15000000.00, 20, 5, 'Wifi, Điều hòa trung tâm, View sông Hàn', 'Văn phòng hạng A ngay trung tâm, thuận tiện giao dịch.', 'green-plaza.jpg', 1, 'available'),
('Tòa nhà Software Park', 2, '02 Quang Trung', 'Hải Châu', 200, 35000000.00, 50, 3, 'Server room, Bảo vệ 24/7, Canteen', 'Không gian rộng rãi, phù hợp công ty công nghệ.', 'software-park.jpg', 1, 'available'),
('Smart Office Sơn Trà', 3, 'Phạm Văn Đồng', 'Sơn Trà', 45, 7500000.00, 10, 2, 'Wifi, Máy in, Trà cafe miễn phí', 'Văn phòng trọn gói cho startup nhỏ.', 'sontra-office.jpg', 0, 'available'),
('Coworking Space An Thượng', 4, 'An Thượng 2', 'Ngũ Hành Sơn', 30, 4000000.00, 5, 1, 'Không gian mở, Bể bơi, BBQ', 'Môi trường làm việc sáng tạo cho freelancer.', 'coworking-an-thuong.jpg', 0, 'available'),
('Luxury Building Nguyễn Văn Linh', 1, 'Nguyễn Văn Linh', 'Thanh Khê', 150, 45000000.00, 40, 12, 'Thang máy tốc độ cao, Hầm xe rộng', 'Tòa nhà văn phòng cao cấp nhất trục đường tài chính.', 'nvl-building.jpg', 1, 'available'),
('Văn phòng Mini Cẩm Lệ', 3, 'Cách Mạng Tháng 8', 'Cẩm Lệ', 40, 5000000.00, 8, 2, 'Wifi, Điện nước giá dân', 'Văn phòng giá rẻ, tiết kiệm chi phí.', 'camle-mini.jpg', 0, 'available');

-- 5. TẠO BẢNG YÊU CẦU ĐẶT XEM (BOOKING REQUESTS)
CREATE TABLE `booking_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `office_id` int(11) NOT NULL,
  `customer_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','processing','viewing','negotiating','won','lost') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `assigned_staff` int(11) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_booking_status` (`status`),
  CONSTRAINT `fk_booking_office` FOREIGN KEY (`office_id`) REFERENCES `offices` (`id`),
  CONSTRAINT `fk_booking_staff` FOREIGN KEY (`assigned_staff`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu booking
INSERT INTO `booking_requests` (`office_id`, `customer_name`, `customer_phone`, `customer_email`, `note`, `status`, `assigned_staff`) VALUES
(1, 'Anh Minh', '0909123456', 'minh@gmail.com', 'Muốn xem trong tuần này, giờ hành chính', 'pending', NULL),
(2, 'Chị Lan', '0912233445', 'lan@gmail.com', 'Cần gấp trong tháng tới', 'processing', 2);

-- 6. TẠO BẢNG LỊCH HẸN (APPOINTMENTS)
CREATE TABLE `appointments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `appointment_time` datetime NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_appoint_booking` FOREIGN KEY (`booking_id`) REFERENCES `booking_requests` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. TẠO BẢNG BANNERS (SLIDESHOW)
CREATE TABLE `banners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` enum('slider','banner_home','footer') COLLATE utf8mb4_unicode_ci DEFAULT 'slider',
  `status` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `banners` (`title`, `image`, `position`) VALUES
('Văn phòng trung tâm Đà Nẵng', 'banner.jpg', 'slider'),
('Coworking Space Sáng Tạo', 'banner2.jpg', 'slider');

-- 8. TRIGGERS TỰ ĐỘNG CẬP NHẬT TRẠNG THÁI VĂN PHÒNG

DELIMITER $$

-- Trigger 1: Khi booking thành công (won) -> Chuyển văn phòng sang 'occupied'
CREATE TRIGGER `trg_booking_won` AFTER UPDATE ON `booking_requests`
FOR EACH ROW
BEGIN
    IF NEW.status = 'won' THEN
        UPDATE `offices` SET `status` = 'occupied' WHERE `id` = NEW.office_id;
    END IF;
END$$

-- Trigger 2: Khi booking thất bại (lost) -> Trả trạng thái văn phòng về 'available'
-- (Lưu ý: Chỉ nên dùng nếu chắc chắn không còn booking nào khác đang giữ chỗ)
CREATE TRIGGER `trg_booking_lost` AFTER UPDATE ON `booking_requests`
FOR EACH ROW
BEGIN
    IF NEW.status = 'lost' THEN
        UPDATE `offices` SET `status` = 'available' WHERE `id` = NEW.office_id;
    END IF;
END$$

DELIMITER ;