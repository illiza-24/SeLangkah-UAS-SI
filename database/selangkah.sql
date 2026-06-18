-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for selangkah_db
CREATE DATABASE IF NOT EXISTS `selangkah_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `selangkah_db`;

-- Dumping structure for table selangkah_db.admin
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','admin') DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table selangkah_db.admin: ~0 rows (approximately)
INSERT INTO `admin` (`id`, `nama`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
	(1, 'Admin SeLangkah', 'admin@selangkah.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin', '2026-05-20 08:40:37', '2026-05-20 08:40:37'),
	(2, 'Admin SeLangkah 2', 'adminselangkah2@gmail.com', '$2y$10$8Z029PkJwdJnSgQ9kb72XODNq81bjvA2zn/MhBVPgy2T4h2JMfM7S', 'admin', '2026-06-04 02:11:15', '2026-06-04 02:11:15');

-- Dumping structure for table selangkah_db.destinasi
CREATE TABLE IF NOT EXISTS `destinasi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `deskripsi` text,
  `kategori_id` int DEFAULT NULL,
  `kabupaten` varchar(100) DEFAULT NULL,
  `koordinat_lat` decimal(10,8) DEFAULT NULL,
  `koordinat_lng` decimal(11,8) DEFAULT NULL,
  `cara_akses` text,
  `waktu_terbaik` varchar(200) DEFAULT NULL,
  `tips_lokal` text,
  `foto_utama` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `kategori_id` (`kategori_id`),
  CONSTRAINT `destinasi_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table selangkah_db.destinasi: ~3 rows (approximately)
INSERT INTO `destinasi` (`id`, `nama`, `slug`, `deskripsi`, `kategori_id`, `kabupaten`, `koordinat_lat`, `koordinat_lng`, `cara_akses`, `waktu_terbaik`, `tips_lokal`, `foto_utama`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'Pucok Krueng', 'pucok-krueng', 'Kolam alami tersembunyi di Lhoknga yang menawarkan air berwarna biru kehijauan jernih di antara tebing-tebing karst yang memukau. Hanya 17 kilometer dari pusat kota Banda Aceh, tempat ini masih sangat sepi dan belum banyak diketahui wisatawan. Airnya yang segar dan pemandangan tebingnya yang dramatis menjadikan Pucok Krueng sebagai salah satu spot terbaik untuk melepas penat di Aceh.', 1, 'Aceh Besar', 5.46770000, 95.24990000, 'Dari Banda Aceh ke arah Lhoknga sekitar 17 km, ikuti jalan utama Banda Aceh-Meulaboh. Setelah jembatan Krueng Raba belok kiri ikuti jalan tanah. Tersedia ojek lokal dari pinggir jalan utama.', 'Pagi hari pukul 07.00-10.00 untuk mendapat cahaya terbaik dan air paling jernih', 'Bawa sandal gunung karena medan berbatu. Jangan datang saat musim hujan karena air bisa keruh. Minta panduan warga lokal untuk rute terbaik.', '6a20ed339375b.jpg', 'aktif', '2026-06-04 02:39:01', '2026-06-04 03:12:51'),
	(2, 'Air Terjun Blang Kulam', 'air-terjun-blang-kulam', 'Air terjun tiga tingkatan yang tersembunyi di pedalaman Aceh Utara. Setiap tingkatan menawarkan kolam alami dengan air yang sangat jernih dan segar, ideal untuk berenang setelah perjalanan menantang melewati trek hutan yang masih asri. Suasananya tenang dan jauh dari keramaian, menjadikannya surga tersembunyi bagi pencinta alam yang ingin melarikan diri dari rutinitas.', 1, 'Aceh Utara', 5.05000000, 97.50000000, 'Dari Lhokseumawe ke arah selatan sekitar 1 hingga 1,5 jam perjalanan. Ikuti jalan menuju Kecamatan Sawang, lanjutkan dengan ojek atau jalan kaki sekitar 2 km melalui jalan setapak hutan.', 'Musim kemarau April hingga September, debit air ideal dan jalan tidak licin', 'Gunakan sepatu hiking karena jalan menuju lokasi cukup menantang. Bawa bekal dan air minum karena tidak ada warung di sekitar lokasi. Datang berkelompok untuk keamanan.', '6a20edc6b5676.jpg', 'aktif', '2026-06-04 03:15:18', '2026-06-04 03:15:18'),
	(3, 'Benteng Jepang Anoi Itam, Sabang', 'benteng-jepang-anoi-itam-sabang', 'Peninggalan bersejarah dari masa Perang Dunia II yang tersembunyi di perbukitan Sabang. Benteng ini dibangun oleh tentara Jepang sebagai pos pertahanan strategis karena posisi Sabang yang menghadap langsung ke Selat Malaka. Struktur betonnya masih berdiri kokoh hingga hari ini, dikelilingi lebatnya hutan tropis yang menambah kesan misterius. Dari atas benteng, pengunjung bisa menikmati panorama laut lepas yang memukau, menjadikannya spot yang langka karena memadukan nilai sejarah dan keindahan alam sekaligus.', 2, 'Sabang', 5.84320000, 95.31420000, 'Dari pusat Kota Sabang sekitar 15 menit berkendara ke arah Anoi Itam. Ikuti jalan menuju Pantai Anoi Itam, benteng berada di atas bukit dengan jalan setapak yang bisa ditempuh jalan kaki sekitar 10-15 menit.', 'Pagi hari pukul 07.00-10.00 sebelum terik matahari, pemandangan laut paling jernih di waktu ini', 'Gunakan alas kaki yang nyaman karena jalan menuju benteng berbatu dan menanjak. Jangan merusak struktur benteng karena merupakan cagar budaya.', '', 'nonaktif', '2026-06-04 03:18:39', '2026-06-18 06:49:13'),
	(4, 'Makam Teungku Glee Iniem', 'makam-teungku-glee-iniem', 'Kompleks makam bersejarah yang terletak di Desa Krueng Kalee, Kecamatan Darussalam, Aceh Besar. Di dalamnya terdapat makam Teungku Glee Iniem, seorang ulama keturunan Tengku Umar dari Yaman yang diyakini memiliki karamah dan berjasa dalam penyebaran Islam. Suasana di sekitar makam sejuk dan asri, dikelilingi pepohonan rimbun, menjadikannya tempat ziarah yang tenang dan jarang ramai wisatawan.', 4, 'Aceh Besar', 5.57822300, 95.41769400, 'Lokasinya berjarak sekitar 700 meter dari Dayah Darul Ihsan. Dari Tungkop (dekat Kampus Darussalam), perjalanan sekitar 15 menit menggunakan sepeda motor melalui jalan beraspal, dilanjutkan dengan jalan semen.', 'agi hingga siang hari (sekitar pukul 09.00–14.00 WIB), saat cuaca cerah agar suasana rimbun pepohonan terasa lebih sejuk dan nyaman untuk berziarah.', 'Tetap menjaga sopan santun karena tempat ini masih aktif digunakan untuk ziarah oleh masyarakat sekitar.', NULL, 'aktif', '2026-06-18 06:50:03', '2026-06-18 06:50:03');

-- Dumping structure for table selangkah_db.favorit
CREATE TABLE IF NOT EXISTS `favorit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `destinasi_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `destinasi_id` (`destinasi_id`),
  CONSTRAINT `favorit_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `favorit_ibfk_2` FOREIGN KEY (`destinasi_id`) REFERENCES `destinasi` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table selangkah_db.favorit: ~1 rows (approximately)
INSERT INTO `favorit` (`id`, `user_id`, `destinasi_id`, `created_at`) VALUES
	(5, 2, 2, '2026-06-18 06:48:19');

-- Dumping structure for table selangkah_db.kategori
CREATE TABLE IF NOT EXISTS `kategori` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `deskripsi` text,
  `icon` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table selangkah_db.kategori: ~4 rows (approximately)
INSERT INTO `kategori` (`id`, `nama`, `slug`, `deskripsi`, `icon`, `created_at`) VALUES
	(1, 'Wisata Alam', 'wisata-alam', 'Destinasi alam tersembunyi yang belum banyak dikenal', 'fa-mountain', '2026-05-20 08:39:31'),
	(2, 'Wisata Budaya', 'wisata-budaya', 'Tempat bersejarah dan kaya nilai budaya lokal', 'fa-landmark', '2026-05-20 08:39:31'),
	(4, 'Wisata Religi', 'wisata-religi', 'Tempat ziarah dan wisata religi tersembunyi', 'fa-mosque', '2026-05-20 08:39:31');

-- Dumping structure for table selangkah_db.submission
CREATE TABLE IF NOT EXISTS `submission` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `nama` varchar(200) NOT NULL,
  `kategori_id` int DEFAULT NULL,
  `kabupaten` varchar(100) DEFAULT NULL,
  `deskripsi` text,
  `koordinat_lat` decimal(10,8) DEFAULT NULL,
  `koordinat_lng` decimal(11,8) DEFAULT NULL,
  `cara_akses` text,
  `waktu_terbaik` varchar(200) DEFAULT NULL,
  `tips_lokal` text,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('menunggu','disetujui','ditolak') DEFAULT 'menunggu',
  `catatan_admin` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `kategori_id` (`kategori_id`),
  CONSTRAINT `submission_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `submission_ibfk_2` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table selangkah_db.submission: ~1 rows (approximately)
INSERT INTO `submission` (`id`, `user_id`, `nama`, `kategori_id`, `kabupaten`, `deskripsi`, `koordinat_lat`, `koordinat_lng`, `cara_akses`, `waktu_terbaik`, `tips_lokal`, `foto`, `status`, `catatan_admin`, `created_at`) VALUES
	(1, 2, 'Makam Teungku Glee Iniem', 4, 'Aceh Besar', 'Kompleks makam bersejarah yang terletak di Desa Krueng Kalee, Kecamatan Darussalam, Aceh Besar. Di dalamnya terdapat makam Teungku Glee Iniem, seorang ulama keturunan Tengku Umar dari Yaman yang diyakini memiliki karamah dan berjasa dalam penyebaran Islam. Suasana di sekitar makam sejuk dan asri, dikelilingi pepohonan rimbun, menjadikannya tempat ziarah yang tenang dan jarang ramai wisatawan.', 5.57822300, 95.41769400, 'Lokasinya berjarak sekitar 700 meter dari Dayah Darul Ihsan. Dari Tungkop (dekat Kampus Darussalam), perjalanan sekitar 15 menit menggunakan sepeda motor melalui jalan beraspal, dilanjutkan dengan jalan semen.', 'agi hingga siang hari (sekitar pukul 09.00–14.00 WIB), saat cuaca cerah agar suasana rimbun pepohonan terasa lebih sejuk dan nyaman untuk berziarah.', 'Tetap menjaga sopan santun karena tempat ini masih aktif digunakan untuk ziarah oleh masyarakat sekitar.', NULL, 'disetujui', NULL, '2026-06-18 04:54:41');

-- Dumping structure for table selangkah_db.umkm
CREATE TABLE IF NOT EXISTS `umkm` (
  `id` int NOT NULL AUTO_INCREMENT,
  `destinasi_id` int DEFAULT NULL,
  `nama` varchar(200) NOT NULL,
  `jenis` varchar(100) DEFAULT NULL,
  `deskripsi` text,
  `kontak` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `destinasi_id` (`destinasi_id`),
  CONSTRAINT `umkm_ibfk_1` FOREIGN KEY (`destinasi_id`) REFERENCES `destinasi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table selangkah_db.umkm: ~0 rows (approximately)

-- Dumping structure for table selangkah_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table selangkah_db.users: ~0 rows (approximately)
INSERT INTO `users` (`id`, `nama`, `email`, `password`, `created_at`, `updated_at`) VALUES
	(1, 'Kevin', 'Adminkevin@gmail.com', '$2y$10$BWDBatMsqIL.OlZKH6efP.6f2bZp83mGLL593SPeq/AlGBSJkDswa', '2026-05-21 02:07:25', '2026-05-21 02:07:25'),
	(2, 'dedek', 'dedekimoep@gmail.com', '$2y$10$FkqjahtG2AVMf2hfs6ekcOaf4htoITZIWSKbVibEqGhhGwUdowNna', '2026-06-04 02:41:31', '2026-06-04 02:41:31');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
