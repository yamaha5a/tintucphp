-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 02, 2025 at 04:51 PM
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
-- Database: `tintuc`
--

-- --------------------------------------------------------

--
-- Table structure for table `tin_tuc`
--

CREATE TABLE `tin_tuc` (
  `id` int(11) NOT NULL,
  `tieu_de` varchar(255) NOT NULL,
  `noi_dung` text NOT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `ngay_dang` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tin_tuc`
--

INSERT INTO `tin_tuc` (`id`, `tieu_de`, `noi_dung`, `hinh_anh`, `ngay_dang`) VALUES
(5, 'Vì sao bão Bualoi gây thiệt hại lớn?', 'Dự báo sát, công tác ứng phó triển khai từ sớm, song bão Bualoi vẫn gây thiệt hại nặng nề bởi tạo tổ hợp đa thiên tai và một phần tâm lý chủ quan từ người dân.\r\n\r\nBão Bualoi đổ bộ Nghệ An - bắc Quảng Trị ngày 29/9 với sức gió cấp 8-11 khiến 36 người chết, 21 người mất tích, hơn 150.000 ngôi nhà tốc mái, hư hỏng, 147 người bị thương, 8.200 cột điện gãy đổ làm gần 2,7 triệu khách hàng mất điện. Đến sáng nay vẫn còn hơn 770.000 khách hàng khu vực Thanh Hóa - Quảng Trị chưa có điện trở lại. Thiệt hại kinh tế hơn 11.455 tỷ đồng.\r\n\r\nTrung tâm Dự báo Khí tượng Thủy văn quốc gia liên tục cập nhật diễn biến, cảnh báo Bualoi di chuyển rất nhanh (gần gấp đôi tốc độ trung bình), cường độ bão mạnh, phạm vi ảnh hưởng rộng, có thể gây tác động tổng hợp của nhiều loại hình thiên tai như gió mạnh, mưa lớn, lũ, lũ quét, sạt lở đất và ngập lụt.\r\n\r\nRiêng về mưa, trung tâm cảnh báo từ đêm 27 đến ngày 30/9, Bắc Bộ và khu vực từ Thanh Hóa đến TP Huế có khả năng xảy ra đợt mưa lớn diện rộng với tổng lượng phổ biến 100-300 mm, cục bộ có nơi trên 400 mm. Riêng đồng bằng Bắc Bộ và từ Thanh Hóa đến Quảng Trị mưa 200-400 mm, có nơi trên 600 mm. Hà Nội là một trong 6 tỉnh thành đồng bằng Bắc Bộ, bên cạnh Hải Phòng, Quảng Ninh, Hưng Yên, Bắc Ninh, Ninh Bình.', '1759416549_oto-hu-hong-trong-bao-17593442-2841-5974-1759345352.webp', '2025-10-02 21:49:09'),
(6, 'Ngộ độc tập thể sau bữa trưa học đường có thịt cá mập', 'IndonesiaMón thịt cá mập trong suất cơm học đường miễn phí bị nghi là nguyên nhân 25 người ngộ độc.\r\n\r\n24 học sinh và một giáo viên phải nhập viện điều trị sau khi dùng suất cơm theo chương trình bữa trưa miễn phí tại huyện Ketapang, phía tây tỉnh Kalimantan hôm 24/9. Trong suất ăn có cơm, phi lê cá mập sốt cà chua, đậu phụ rán, bắp cải xào cà rốt và dưa lưới.\r\n\r\nMột học sinh tiểu học ở Bandung, tỉnh Tây Java, điều trị vì ngộ độc sau khi dùng bữa trưa học đường miễn phí, ngày 25/9. Ảnh: Reuters\r\nMột học sinh tiểu học ở Bandung, tỉnh Tây Java, điều trị vì ngộ độc sau khi dùng bữa trưa học đường miễn phí, ngày 25/9. Ảnh: Reuters\r\n\r\nTheo chính quyền Indonesia, nguyên nhân là món đậu phụ và một số loại rau củ, trái cây bị nhiễm độc. Tuy nhiên, ban quản lý một trường học ở Ketapang cho rằng thịt cá mập mới là nguyên nhân. Họ chỉ trích tại sao chính quyền lại cho phép sử dụng loại cá có hàm lượng thủy ngân cao trong thịt làm thức ăn cho trẻ em.\r\n\r\nPhó giám đốc cơ quan Dinh dưỡng Quốc gia Indonesia Nanik Deyang cho hay người dân trong khu vực vẫn thường ăn thịt cá mập.', '1759416611_2025-10-01t091217z-1131507810-2840-1511-1759399014.webp', '2025-10-02 21:50:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tin_tuc`
--
ALTER TABLE `tin_tuc`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tin_tuc`
--
ALTER TABLE `tin_tuc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
