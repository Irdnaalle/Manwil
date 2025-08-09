<br />
<b>Warning</b>:  Undefined variable $F in <b>C:\laragon\www\adminer\adminer.php</b> on line <b>1147</b><br />
-- Adminer 4.8.1 MySQL 8.0.30 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `kegiatan`;
CREATE TABLE `kegiatan` (
  `id_kegiatan` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `wilayah` varchar(100) NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `nomor` varchar(10) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `status` enum('Belum Dikerjakan','Sedang Dikerjakan','Selesai') NOT NULL DEFAULT 'Belum Dikerjakan',
  PRIMARY KEY (`id_kegiatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


-- 2025-08-09 06:06:10
