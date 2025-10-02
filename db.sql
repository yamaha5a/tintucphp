-- Tạo database
CREATE DATABASE IF NOT EXISTS tintuc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tintuc;

-- Tạo bảng tin_tuc
CREATE TABLE IF NOT EXISTS tin_tuc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tieu_de VARCHAR(255) NOT NULL,
    noi_dung TEXT NOT NULL,
    hinh_anh VARCHAR(255),
    ngay_dang DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Thêm dữ liệu mẫu
INSERT INTO tin_tuc (tieu_de, noi_dung, hinh_anh)
VALUES 
('Tin tức 1', 'Nội dung tin tức 1', 'hinh1.jpg'),
('Tin tức 2', 'Nội dung tin tức 2', 'hinh2.jpg'),
('Tin nóng 3', 'Nội dung tin nóng mới nhất', 'hinh3.jpg');
