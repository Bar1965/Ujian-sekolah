-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 25, 2025 at 06:16 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ujian`
--

-- --------------------------------------------------------

--
-- Table structure for table `hasil_ujian`
--

CREATE TABLE `hasil_ujian` (
  `id_hasil` int(11) NOT NULL,
  `id_ujian` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `skor` int(11) NOT NULL,
  `nilai` decimal(5,2) NOT NULL,
  `waktu_selesai` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('belum','aktif','selesai') DEFAULT 'belum'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jawaban`
--

CREATE TABLE `jawaban` (
  `id_jawaban` int(11) NOT NULL,
  `id_ujian` int(11) NOT NULL,
  `id_soal` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `jawaban` char(1) NOT NULL,
  `waktu_jawab` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_siswa`
--

CREATE TABLE `jawaban_siswa` (
  `id` int(11) NOT NULL,
  `id_ujian` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `id_soal` int(11) NOT NULL,
  `jawaban` varchar(255) DEFAULT NULL,
  `benar` tinyint(1) DEFAULT 0,
  `waktu_dijawab` timestamp NOT NULL DEFAULT current_timestamp(),
  `ragu` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jawaban_siswa`
--

INSERT INTO `jawaban_siswa` (`id`, `id_ujian`, `id_siswa`, `id_soal`, `jawaban`, `benar`, `waktu_dijawab`, `ragu`) VALUES
(1, 8, 12, 74, 'A', 0, '2025-09-03 02:01:24', 0),
(2, 8, 12, 74, 'A', 0, '2025-09-03 02:01:30', 0),
(3, 8, 12, 78, 'B', 0, '2025-09-03 02:04:54', 0),
(4, 8, 12, 78, 'B', 0, '2025-09-03 02:06:07', 1),
(5, 8, 12, 78, 'B', 0, '2025-09-03 02:16:00', 1),
(6, 8, 12, 74, 'D', 0, '2025-09-04 00:15:23', 1),
(7, 8, 12, 74, 'D', 0, '2025-09-04 00:15:37', 0),
(8, 8, 12, 74, 'D', 0, '2025-09-04 00:22:41', 0),
(9, 8, 12, 74, 'D', 0, '2025-09-04 00:33:45', 1),
(10, 8, 12, 74, 'D', 0, '2025-09-04 00:39:32', 1),
(11, 8, 12, 63, 'C', 0, '2025-09-04 00:39:35', 0),
(12, 8, 12, 69, 'D', 0, '2025-09-04 00:39:38', 0),
(13, 8, 12, 73, 'D', 0, '2025-09-04 00:40:14', 0),
(14, 8, 12, 79, 'B', 0, '2025-09-04 00:40:17', 0),
(15, 8, 12, 66, 'A', 0, '2025-09-04 00:40:20', 0),
(16, 8, 12, 76, 'D', 0, '2025-09-04 00:40:23', 0),
(17, 8, 12, 67, 'D', 0, '2025-09-04 00:40:26', 0),
(18, 8, 12, 65, 'A', 0, '2025-09-04 00:40:29', 0),
(19, 8, 12, 70, 'D', 0, '2025-09-04 00:40:32', 0),
(20, 8, 12, 68, 'B', 0, '2025-09-04 00:40:36', 0),
(21, 8, 12, 75, 'A', 0, '2025-09-04 00:40:43', 0),
(22, 8, 12, 71, 'D', 0, '2025-09-04 00:40:46', 0),
(23, 8, 12, 72, 'C', 0, '2025-09-04 00:40:50', 0),
(24, 8, 12, 64, 'D', 0, '2025-09-04 00:40:52', 0),
(25, 8, 12, 78, 'A', 0, '2025-09-04 00:40:56', 0),
(26, 8, 12, 62, 'D', 0, '2025-09-04 00:40:59', 0),
(27, 8, 12, 80, 'C', 0, '2025-09-04 00:41:02', 0),
(28, 8, 12, 61, 'D', 0, '2025-09-04 00:41:05', 0),
(29, 8, 12, 77, 'B', 0, '2025-09-04 00:41:08', 0),
(30, 8, 12, 75, 'C', 0, '2025-09-08 00:34:09', 0),
(31, 8, 12, 68, 'D', 0, '2025-09-08 00:34:11', 0),
(32, 8, 12, 69, 'C', 0, '2025-09-08 00:34:14', 0),
(33, 8, 12, 78, 'D', 0, '2025-09-08 00:34:17', 0),
(34, 8, 12, 76, 'A', 0, '2025-09-08 00:34:20', 0),
(35, 8, 12, 79, 'D', 0, '2025-09-08 00:34:23', 0),
(36, 8, 12, 80, 'C', 0, '2025-09-08 00:34:26', 0),
(37, 8, 12, 61, 'D', 0, '2025-09-08 00:34:29', 0),
(38, 8, 12, 67, 'D', 0, '2025-09-08 00:34:31', 0),
(39, 8, 12, 66, 'D', 0, '2025-09-08 00:34:35', 0),
(40, 8, 12, 64, 'C', 0, '2025-09-08 00:34:38', 0),
(41, 8, 12, 77, 'D', 0, '2025-09-08 00:34:41', 0),
(42, 8, 12, 74, 'A', 0, '2025-09-08 00:34:43', 0),
(43, 8, 12, 72, 'D', 0, '2025-09-08 00:34:47', 0),
(44, 8, 12, 65, 'D', 0, '2025-09-08 00:34:50', 0),
(45, 8, 12, 63, 'B', 0, '2025-09-08 00:34:53', 0),
(46, 8, 12, 70, 'D', 0, '2025-09-08 00:34:56', 0),
(47, 8, 12, 71, 'B', 0, '2025-09-08 00:34:59', 0),
(48, 8, 12, 62, 'D', 0, '2025-09-08 00:35:02', 0),
(49, 8, 12, 73, 'A', 0, '2025-09-08 00:35:05', 0),
(50, 8, 12, 75, 'C', 0, '2025-09-08 00:38:57', 0),
(51, 8, 12, 74, 'D', 0, '2025-09-08 00:39:03', 0),
(52, 8, 12, 80, 'A', 0, '2025-09-08 00:40:16', 0),
(53, 8, 12, 63, 'B', 0, '2025-09-08 00:40:18', 0),
(54, 8, 12, 74, 'C', 0, '2025-09-08 00:40:21', 0),
(55, 8, 12, 77, 'D', 0, '2025-09-08 00:40:24', 0),
(56, 8, 12, 64, 'C', 0, '2025-09-08 00:40:28', 0),
(57, 8, 12, 69, 'D', 0, '2025-09-08 00:40:34', 0),
(58, 8, 12, 67, 'D', 0, '2025-09-08 00:40:38', 0),
(59, 8, 12, 65, 'C', 0, '2025-09-08 00:40:42', 0),
(60, 8, 12, 79, 'B', 0, '2025-09-08 00:40:46', 0),
(61, 8, 12, 73, 'C', 0, '2025-09-08 00:40:50', 0),
(62, 8, 12, 78, 'D', 0, '2025-09-08 00:40:54', 0),
(63, 8, 12, 61, 'D', 0, '2025-09-08 00:40:57', 0),
(64, 8, 12, 75, 'A', 0, '2025-09-08 00:41:02', 0),
(65, 8, 12, 76, 'D', 0, '2025-09-08 00:41:05', 0),
(66, 8, 12, 71, 'D', 0, '2025-09-08 00:41:08', 0),
(67, 8, 12, 62, 'D', 0, '2025-09-08 00:41:11', 0),
(68, 8, 12, 66, 'D', 0, '2025-09-08 00:41:15', 0),
(69, 8, 12, 72, 'A', 0, '2025-09-08 00:41:18', 0),
(70, 8, 12, 68, 'D', 0, '2025-09-08 00:41:20', 0),
(71, 8, 12, 70, 'D', 0, '2025-09-08 00:41:23', 0),
(72, 2, 3, 5, 'A', 0, '2025-09-16 13:20:47', 1),
(73, 2, 3, 9, 'A', 0, '2025-09-25 00:52:50', 0),
(74, 2, 3, 16, 'D', 0, '2025-09-25 00:52:56', 0),
(75, 2, 3, 7, 'C', 0, '2025-09-25 00:53:04', 0),
(76, 2, 3, 2, 'A', 0, '2025-09-25 00:54:14', 0),
(77, 2, 3, 15, 'D', 0, '2025-09-25 00:54:17', 0),
(78, 2, 3, 14, 'C', 0, '2025-09-25 00:54:20', 0),
(79, 2, 3, 19, 'A', 0, '2025-09-25 00:58:19', 0),
(80, 2, 3, 19, 'A', 0, '2025-09-25 00:58:31', 0),
(81, 2, 3, 19, 'A', 0, '2025-09-25 00:59:41', 0),
(82, 2, 3, 14, 'C', 0, '2025-09-25 01:00:04', 1),
(83, 2, 3, 19, 'A', 0, '2025-09-25 01:01:55', 0),
(84, 2, 3, 2, 'A', 0, '2025-09-25 01:03:17', 0),
(85, 2, 3, 2, 'A', 0, '2025-09-25 01:06:52', 1),
(86, 2, 3, 15, 'D', 0, '2025-09-25 01:09:57', 0),
(87, 2, 3, 15, 'D', 0, '2025-09-25 01:11:36', 0),
(88, 2, 3, 13, 'C', 0, '2025-09-25 01:12:12', 0),
(89, 2, 3, 12, 'D', 0, '2025-09-25 01:12:16', 0),
(90, 2, 3, 7, 'A', 0, '2025-09-25 01:12:19', 0),
(91, 2, 3, 9, 'D', 0, '2025-09-25 01:12:22', 0),
(92, 2, 3, 1, 'A', 0, '2025-09-25 01:12:27', 0),
(93, 2, 3, 4, 'B', 0, '2025-09-25 01:12:31', 0),
(94, 2, 3, 5, 'D', 0, '2025-09-25 01:12:35', 0),
(95, 2, 3, 8, 'A', 0, '2025-09-25 01:12:39', 0),
(96, 2, 3, 17, 'C', 0, '2025-09-25 01:12:43', 0),
(97, 2, 3, 16, 'A', 0, '2025-09-25 01:12:47', 0),
(98, 2, 3, 11, 'C', 0, '2025-09-25 01:12:50', 0),
(99, 2, 3, 10, 'D', 0, '2025-09-25 01:12:54', 0),
(100, 2, 3, 3, 'A', 0, '2025-09-25 01:13:00', 0),
(101, 2, 3, 6, 'D', 0, '2025-09-25 01:13:04', 0),
(102, 2, 3, 20, 'D', 0, '2025-09-25 01:13:08', 0),
(103, 2, 3, 14, 'C', 0, '2025-09-25 01:13:15', 0),
(104, 2, 3, 2, 'A', 0, '2025-09-25 01:13:21', 0),
(105, 2, 3, 18, 'B', 0, '2025-09-25 01:13:27', 0);

-- --------------------------------------------------------

--
-- Table structure for table `mapel`
--

CREATE TABLE `mapel` (
  `id_mapel` int(11) NOT NULL,
  `nama_mapel` varchar(100) DEFAULT NULL,
  `id_guru` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mapel`
--

INSERT INTO `mapel` (`id_mapel`, `nama_mapel`, `id_guru`) VALUES
(1, 'IPA', 2),
(2, 'Matematika', 7),
(3, 'PAI', 1),
(4, 'Matematika - Bisnis', 14);

-- --------------------------------------------------------

--
-- Table structure for table `soal`
--

CREATE TABLE `soal` (
  `id_soal` int(11) NOT NULL,
  `id_mapel` int(11) DEFAULT NULL,
  `tingkatan` varchar(20) DEFAULT NULL,
  `soal` text DEFAULT NULL,
  `pilihan_a` text DEFAULT NULL,
  `pilihan_b` text DEFAULT NULL,
  `pilihan_c` text DEFAULT NULL,
  `pilihan_d` text DEFAULT NULL,
  `jawaban` varchar(1) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `soal`
--

INSERT INTO `soal` (`id_soal`, `id_mapel`, `tingkatan`, `soal`, `pilihan_a`, `pilihan_b`, `pilihan_c`, `pilihan_d`, `jawaban`, `created_at`) VALUES
(1, 1, 'XII', 'Apa fungsi utama akar pada tumbuhan?', 'Menyerap air dan mineral', 'Melakukan fotosintesis', 'Menyimpan cadangan makanan', 'Melindungi batang', 'A', '2025-08-20 02:52:26'),
(2, 1, 'XII', 'Planet manakah yang dikenal sebagai planet merah?', 'Venus', 'Mars', 'Jupiter', 'Saturnus', 'B', '2025-08-20 02:52:26'),
(3, 1, 'XII', 'Bagian sel yang berfungsi sebagai pusat pengendali adalah?', 'Mitokondria', 'Ribosom', 'Nukleus', 'Sitoplasma', 'C', '2025-08-20 02:52:26'),
(4, 1, 'XII', 'Apa satuan dari gaya?', 'Newton', 'Joule', 'Watt', 'Pascal', 'A', '2025-08-20 02:52:26'),
(5, 1, 'XII', 'Proses perubahan air menjadi uap disebut?', 'Kondensasi', 'Evaporasi', 'Presipitasi', 'Sublimasi', 'B', '2025-08-20 02:52:26'),
(6, 1, 'XII', 'Hewan yang berkembang biak dengan cara bertelur disebut?', 'Vivipar', 'Ovipar', 'Ovovivipar', 'Metamorfik', 'B', '2025-08-20 02:52:26'),
(7, 1, 'XII', 'Apa alat pernapasan utama pada ikan?', 'Paru-paru', 'Trakea', 'Insang', 'Kulit', 'C', '2025-08-20 02:52:26'),
(8, 1, 'XII', 'Zat yang dapat menghantarkan listrik disebut?', 'Isolator', 'Konduktor', 'Semikonduktor', 'Elektrolit', 'B', '2025-08-20 02:52:26'),
(9, 1, 'XII', 'Apa nama proses pembentukan energi di dalam sel?', 'Respirasi sel', 'Fotosintesis', 'Fermentasi', 'Difusi', 'A', '2025-08-20 02:52:26'),
(10, 1, 'XII', 'Bagian tumbuhan tempat berlangsungnya fotosintesis adalah?', 'Akar', 'Batang', 'Daun', 'Bunga', 'C', '2025-08-20 02:52:26'),
(11, 1, 'XII', 'Apa nama planet terbesar di tata surya?', 'Bumi', 'Mars', 'Jupiter', 'Uranus', 'C', '2025-08-20 02:52:26'),
(12, 1, 'XII', 'Apa fungsi hemoglobin dalam darah?', 'Membunuh kuman', 'Mengangkut oksigen', 'Membentuk antibodi', 'Menjaga suhu tubuh', 'B', '2025-08-20 02:52:26'),
(13, 1, 'XII', 'Apa yang terjadi saat benda dikenai gaya?', 'Selalu diam', 'Berubah bentuk atau gerak', 'Mencair', 'Menguap', 'B', '2025-08-20 02:52:26'),
(14, 1, 'XII', 'Apa nama alat ukur suhu?', 'Barometer', 'Termometer', 'Higrometer', 'Altimeter', 'B', '2025-08-20 02:52:26'),
(15, 1, 'XII', 'Apa yang dimaksud dengan daur air?', 'Perubahan air menjadi es', 'Pergerakan air di bumi', 'Siklus air dari bumi ke atmosfer dan kembali', 'Penguapan air laut', 'C', '2025-08-20 02:52:26'),
(16, 1, 'XII', 'Apa fungsi rangka pada manusia?', 'Menyimpan energi', 'Mengatur suhu tubuh', 'Memberi bentuk dan melindungi organ', 'Menyerap nutrisi', 'C', '2025-08-20 02:52:26'),
(17, 1, 'XII', 'Apa nama zat hijau daun?', 'Klorofil', 'Hemoglobin', 'Melanin', 'Karoten', 'A', '2025-08-20 02:52:26'),
(18, 1, 'XII', 'Apa yang menyebabkan terjadinya siang dan malam?', 'Revolusi bumi', 'Rotasi bumi', 'Gravitasi bulan', 'Perubahan cuaca', 'B', '2025-08-20 02:52:26'),
(19, 1, 'XII', 'Apa nama gaya yang menarik benda ke pusat bumi?', 'Gaya gesek', 'Gaya dorong', 'Gaya gravitasi', 'Gaya magnet', 'C', '2025-08-20 02:52:26'),
(20, 1, 'XII', 'Apa yang terjadi jika cermin datar memantulkan cahaya?', 'Cahaya diserap', 'Cahaya dibelokkan', 'Bayangan terbentuk', 'Cahaya hilang', 'C', '2025-08-20 02:52:26'),
(21, 2, 'XII', 'Jika f(x) = 2x? - 3x + 5, maka f(2) = ?', '7', '9', '11', '13', 'C', '2025-08-20 02:52:26'),
(22, 2, 'XII', 'Limit dari (x? - 4)/(x - 2) saat x mendekati 2 adalah?', '0', '2', '4', '6', 'C', '2025-08-20 02:52:26'),
(23, 2, 'XII', 'Turunan dari f(x) = 3x3 adalah?', '9x?', '6x?', '3x?', 'x?', 'A', '2025-08-20 02:52:26'),
(24, 2, 'XII', 'Integral dari ?2x dx adalah?', 'x? + C', '2x? + C', 'x + C', '2x + C', 'A', '2025-08-20 02:52:26'),
(25, 2, 'XII', 'Jika log2x = 3, maka nilai x adalah?', '6', '8', '9', '12', 'B', '2025-08-20 02:52:26'),
(26, 2, 'XII', 'Nilai dari sin 30? adalah?', '0.5', '0.866', '1', '0', 'A', '2025-08-20 02:52:26'),
(27, 2, 'XII', 'Jika f(x) = x? dan g(x) = x + 1, maka f(g(2)) = ?', '9', '6', '4', '3', 'A', '2025-08-20 02:52:26'),
(28, 2, 'XII', 'Turunan dari f(x) = ln(x) adalah?', '1/x', 'x', 'ln(x)', 'x ln(x)', 'A', '2025-08-20 02:52:26'),
(29, 2, 'XII', 'Integral dari ?cos(x) dx adalah?', 'sin(x) + C', '-sin(x) + C', 'cos(x) + C', '-cos(x) + C', 'A', '2025-08-20 02:52:26'),
(30, 2, 'XII', 'Limit dari (x? - 1)/(x - 1) saat x mendekati 1 adalah?', '0', '1', '2', '?', 'C', '2025-08-20 02:52:26'),
(31, 2, 'XII', 'Jika f(x) = 5x - 2, maka invers f?1(x) adalah?', '(x + 2)/5', '(x - 2)/5', '5x + 2', '5x - 2', 'A', '2025-08-20 02:52:26'),
(32, 2, 'XII', 'Turunan dari f(x) = e^x adalah?', 'e^x', 'x?e^x', 'ln(x)', '1/x', 'A', '2025-08-20 02:52:26'),
(33, 2, 'XII', 'Integral dari ?1/x dx adalah?', 'ln|x| + C', '1/x + C', 'x + C', 'x? + C', 'A', '2025-08-20 02:52:26'),
(34, 2, 'XII', 'Jika tan ? = 1, maka nilai ? adalah?', '30?', '45?', '60?', '90?', 'B', '2025-08-20 02:52:26'),
(35, 2, 'XII', 'Limit dari (x3 - 8)/(x - 2) saat x mendekati 2 adalah?', '4', '6', '8', '12', 'D', '2025-08-20 02:52:26'),
(36, 2, 'XII', 'Turunan dari f(x) = ?x adalah?', '1/(2?x)', '?x', 'x?', '2?x', 'A', '2025-08-20 02:52:26'),
(37, 2, 'XII', 'Integral dari ?3x? dx adalah?', 'x3 + C', '3x3 + C', 'x? + C', '6x + C', 'A', '2025-08-20 02:52:26'),
(38, 2, 'XII', 'Jika log10x = 2, maka nilai x adalah?', '10', '100', '1000', '20', 'B', '2025-08-20 02:52:26'),
(39, 2, 'XII', 'Nilai dari cos 60? adalah?', '0.5', '0.866', '1', '0', 'A', '2025-08-20 02:52:26'),
(40, 2, 'XII', 'Jika f(x) = x? - 4x + 3, maka nilai minimum fungsi terjadi saat x = ?', '1', '2', '3', '4', 'B', '2025-08-20 02:52:26'),
(41, 3, 'XII', 'Apa arti dari kata \"iman\"?', 'Percaya', 'Takut', 'Ragu', 'Benci', 'A', '2025-08-20 02:52:26'),
(42, 3, 'XII', 'Rukun iman yang pertama adalah?', 'Iman kepada malaikat', 'Iman kepada kitab', 'Iman kepada Allah', 'Iman kepada rasul', 'C', '2025-08-20 02:52:26'),
(43, 3, 'XII', 'Kitab suci yang diturunkan kepada Nabi Musa adalah?', 'Zabur', 'Injil', 'Taurat', 'Al-Qur an', 'C', '2025-08-20 02:52:26'),
(44, 3, 'XII', 'Hari kiamat disebut juga dengan?', 'Yaumul Hisab', 'Yaumul Mahsyar', 'Yaumul Qiyamah', 'Yaumul Mizan', 'C', '2025-08-20 02:52:26'),
(45, 3, 'XII', 'Salah satu nama malaikat pencatat amal adalah?', 'Munkar', 'Raqib', 'Israfil', 'Ridwan', 'B', '2025-08-20 02:52:26'),
(46, 3, 'XII', 'Nabi terakhir dalam Islam adalah?', 'Nabi Isa', 'Nabi Musa', 'Nabi Muhammad', 'Nabi Ibrahim', 'C', '2025-08-20 02:52:26'),
(47, 3, 'XII', 'Salah satu tanda orang beriman adalah?', 'Rajin beribadah', 'Suka berbohong', 'Malas belajar', 'Tidak peduli sesama', 'A', '2025-08-20 02:52:26'),
(48, 3, 'XII', 'Beriman kepada takdir termasuk rukun iman ke?', '5', '6', '3', '4', 'B', '2025-08-20 02:52:26'),
(49, 3, 'XII', 'Sifat wajib bagi rasul adalah?', 'Khianat', 'Bodoh', 'Fathonah', 'Pendusta', 'C', '2025-08-20 02:52:26'),
(50, 3, 'XII', 'Al-Qur an diturunkan kepada Nabi Muhammad selama?', '10 tahun', '23 tahun', '15 tahun', '5 tahun', 'B', '2025-08-20 02:52:26'),
(51, 3, 'XII', 'Malaikat yang bertugas meniup sangkakala adalah?', 'Jibril', 'Israfil', 'Mikail', 'Izrail', 'B', '2025-08-20 02:52:26'),
(52, 3, 'XII', 'Salah satu kitab suci sebelum Al-Qur an adalah?', 'Zabur', 'Hadis', 'Fiqh', 'Tafsir', 'A', '2025-08-20 02:52:26'),
(53, 3, 'XII', 'Iman kepada hari akhir berarti percaya kepada?', 'Kiamat dan kehidupan setelahnya', 'Kelahiran kembali', 'Reinkarnasi', 'Hari libur', 'A', '2025-08-20 02:52:26'),
(54, 3, 'XII', 'Nabi yang mendapat gelar Khalilullah adalah?', 'Nabi Musa', 'Nabi Ibrahim', 'Nabi Isa', 'Nabi Yusuf', 'B', '2025-08-20 02:52:26'),
(55, 3, 'XII', 'Salah satu contoh perilaku beriman kepada rasul adalah?', 'Menolak ajaran', 'Mengikuti sunnah', 'Mengejek dakwah', 'Melanggar syariat', 'B', '2025-08-20 02:52:26'),
(56, 3, 'XII', 'Beriman kepada malaikat berarti?', 'Percaya bahwa malaikat itu ada dan bertugas sesuai perintah Allah', 'Menyembah malaikat', 'Menjadi malaikat', 'Melawan malaikat', 'A', '2025-08-20 02:52:26'),
(57, 3, 'XII', 'Kitab Injil diturunkan kepada?', 'Nabi Musa', 'Nabi Isa', 'Nabi Muhammad', 'Nabi Daud', 'B', '2025-08-20 02:52:26'),
(58, 3, 'XII', 'Salah satu fungsi iman adalah?', 'Membuat hidup tidak berarti', 'Menambah dosa', 'Memberi ketenangan batin', 'Menjauhkan dari kebaikan', 'C', '2025-08-20 02:52:26'),
(59, 3, 'XII', 'Rasul yang menerima kitab Zabur adalah?', 'Nabi Daud', 'Nabi Isa', 'Nabi Musa', 'Nabi Muhammad', 'A', '2025-08-20 02:52:26'),
(60, 3, 'XII', 'Salah satu bentuk iman kepada Allah adalah?', 'Menyekutukan-Nya', 'Mengingkari-Nya', 'Menyembah-Nya', 'Membenci-Nya', 'C', '2025-08-20 02:52:26'),
(61, 3, 'XI', 'Rukun iman pertama adalah iman kepada ...', 'Malaikat', 'Allah', 'Kitab', 'Rasul', 'B', '2025-08-20 02:59:25'),
(62, 3, 'XI', 'Al-Qur\'an diturunkan selama ... tahun', '10', '20', '22', '23', 'D', '2025-08-20 02:59:25'),
(63, 3, 'XI', 'Kitab Taurat diturunkan kepada Nabi ...', 'Musa', 'Isa', 'Daud', 'Ibrahim', 'A', '2025-08-20 02:59:25'),
(64, 3, 'XI', 'Hukum menuntut ilmu bagi muslim adalah ...', 'Mubah', 'Sunnah', 'Wajib', 'Makruh', 'C', '2025-08-20 02:59:25'),
(65, 3, 'XI', 'Jumlah salat wajib sehari semalam adalah ...', '3', '4', '5', '6', 'C', '2025-08-20 02:59:25'),
(66, 3, 'XI', 'Hari kebangkitan disebut juga ...', 'Yaumul Hisab', 'Yaumul Qiyamah', 'Yaumul Jaza', 'Yaumul Mizan', 'B', '2025-08-20 02:59:25'),
(67, 3, 'XI', 'Perintah berbakti kepada orang tua disebut ...', 'Birrul Walidain', 'Shilaturahmi', 'Ihsan', 'Takwa', 'A', '2025-08-20 02:59:25'),
(68, 3, 'XI', 'Nabi yang mendapat gelar Khalilullah adalah ...', 'Nuh', 'Ibrahim', 'Musa', 'Isa', 'B', '2025-08-20 02:59:25'),
(69, 3, 'XI', 'Puasa Ramadhan diwajibkan pada tahun ... Hijriah', '1', '2', '3', '4', 'B', '2025-08-20 02:59:25'),
(70, 3, 'XI', 'Salat Jumat hukumnya ... bagi laki-laki muslim', 'Wajib', 'Sunnah', 'Mubah', 'Makruh', 'A', '2025-08-20 02:59:25'),
(71, 3, 'XI', 'Nabi Muhammad SAW menerima wahyu pertama di gua ...', 'Tsur', 'Hira', 'Uhud', 'Badar', 'B', '2025-08-20 02:59:25'),
(72, 3, 'XI', 'Jumlah juz dalam Al-Qur\'an adalah ...', '28', '29', '30', '31', 'C', '2025-08-20 02:59:25'),
(73, 3, 'XI', 'Zakat fitrah dibayarkan pada bulan ...', 'Rajab', 'Ramadhan', 'Syawal', 'Muharram', 'B', '2025-08-20 02:59:25'),
(74, 3, 'XI', 'Malaikat pencatat amal buruk bernama ...', 'Raqib', 'Atid', 'Munkar', 'Nakir', 'B', '2025-08-20 02:59:25'),
(75, 3, 'XI', 'Ibadah haji dilaksanakan di kota ...', 'Madinah', 'Mekah', 'Yerusalem', 'Taif', 'B', '2025-08-20 02:59:25'),
(76, 3, 'XI', 'Perang pertama dalam Islam adalah perang ...', 'Khandak', 'Uhud', 'Badar', 'Hunain', 'C', '2025-08-20 02:59:25'),
(77, 3, 'XI', 'Hari kiamat kecil disebut ...', 'Kematian', 'Tsunami', 'Bencana', 'Yaumul Hisab', 'A', '2025-08-20 02:59:25'),
(78, 3, 'XI', 'Rukun Islam yang keempat adalah ...', 'Zakat', 'Puasa', 'Haji', 'Salat', 'B', '2025-08-20 02:59:25'),
(79, 3, 'XI', 'Hukum berpuasa Ramadhan bagi muslim adalah ...', 'Sunnah', 'Wajib', 'Mubah', 'Makruh', 'B', '2025-08-20 02:59:25'),
(80, 3, 'XI', 'Rasul yang menerima wahyu Injil adalah ...', 'Musa', 'Isa', 'Daud', 'Muhammad', 'B', '2025-08-20 02:59:25'),
(84, 4, 'X', 'Berapakah 30 + 100 + 200', '330', '500', '700', '800', 'A', '2025-08-22 12:41:50'),
(85, 4, 'X', 'Harga sebuah barang 50000 dan dijual 65000 Berapakah keuntungan yang diperoleh', '10000', '12000', '15000', '20000', 'a', '2025-08-22 12:49:12'),
(86, 4, 'X', 'Seorang pedagang membeli 10 buku dengan harga 20000 per buah lalu menjual 10 buku seharga 25000 per buah Berapakah laba total', '30000', '40000', '50000', '60000', 'c', '2025-08-22 12:49:12'),
(87, 4, 'X', 'Jika modal usaha 200000 dan keuntungan 20 persen maka laba yang diperoleh adalah', '20000', '30000', '40000', '50000', 'c', '2025-08-22 12:49:12'),
(88, 4, 'X', 'Harga beli sebuah tas 75000 dijual dengan rugi 5000 Berapa harga jualnya', '70000', '72000', '73000', '74000', 'a', '2025-08-22 12:49:12'),
(89, 4, 'X', 'Seorang pedagang membeli barang 100000 dan menjual 120000 Persentase keuntungan adalah', '10', '15', '20', '25', 'c', '2025-08-22 12:49:12'),
(90, 4, 'X', 'Bunga sederhana dari pinjaman 100000 dengan bunga 10 persen per tahun selama 2 tahun adalah', '10000', '15000', '20000', '25000', 'c', '2025-08-22 12:49:12'),
(91, 4, 'X', 'Jika harga barang naik dari 40000 menjadi 50000 maka kenaikan persentasenya adalah', '10', '20', '25', '30', 'b', '2025-08-22 12:49:12'),
(92, 4, 'X', 'Sebuah toko memberi diskon 20 persen dari harga 150000 Berapakah harga setelah diskon', '110000', '115000', '120000', '125000', 'b', '2025-08-22 12:49:12'),
(93, 4, 'X', 'Modal 500000 menghasilkan laba 100000 Persentase keuntungan adalah', '15', '18', '20', '25', 'c', '2025-08-22 12:49:12'),
(94, 4, 'X', 'Harga sebuah barang 80000 dijual dengan laba 25 persen Berapakah harga jual', '90000', '95000', '100000', '105000', 'c', '2025-08-22 12:49:12'),
(95, 4, 'X', 'Jika harga jual 60000 dan rugi 10 persen Berapakah harga beli', '65000', '66000', '67000', '67500', 'a', '2025-08-22 12:49:12'),
(96, 4, 'X', 'Pinjaman 200000 dengan bunga 12 persen per tahun selama 3 tahun menghasilkan bunga', '60000', '70000', '72000', '75000', 'c', '2025-08-22 12:49:12'),
(97, 4, 'X', 'Seorang pedagang membeli 5 lusin barang dengan harga 240000 lalu menjual 1 lusin dengan harga 60000 Berapakah keuntungan total', '60000', '70000', '80000', '90000', 'c', '2025-08-22 12:49:12'),
(98, 4, 'X', 'Jika suatu barang dijual seharga 180000 setelah diskon 10 persen Berapakah harga sebelum diskon', '190000', '195000', '200000', '210000', 'c', '2025-08-22 12:49:12'),
(99, 4, 'X', 'Harga sebuah mesin 2000000 disusutkan 10 persen tiap tahun Setelah 2 tahun nilainya menjadi', '1600000', '1620000', '1700000', '1800000', 'b', '2025-08-22 12:49:12'),
(100, 4, 'X', 'Sebuah barang seharga 90000 mendapat diskon 15 persen Berapakah harga jualnya', '75000', '76000', '76500', '77000', 'c', '2025-08-22 12:49:12'),
(101, 4, 'X', 'Jika modal 400000 dan rugi 50000 maka persentase kerugiannya adalah', '10', '12', '12 5', '15', 'c', '2025-08-22 12:49:12'),
(102, 4, 'X', 'Bunga majemuk dari 100000 dengan bunga 10 persen selama 2 tahun adalah', '21000', '22000', '21000', '20000', 'd', '2025-08-22 12:49:12'),
(103, 4, 'X', 'Seorang pedagang membeli 100 kg beras dengan harga 800000 dan menjual 100 kg dengan harga 900000 Berapakah persentase keuntungannya', '10', '12', '15', '20', 'a', '2025-08-22 12:49:12');

-- --------------------------------------------------------

--
-- Table structure for table `ujian`
--

CREATE TABLE `ujian` (
  `id` int(11) NOT NULL,
  `judul_ujian` varchar(100) NOT NULL,
  `id_mapel` int(11) NOT NULL,
  `tanggal_ujian` date NOT NULL,
  `waktu_mulai` time NOT NULL,
  `durasi` int(11) NOT NULL COMMENT 'Dalam menit',
  `kelas` varchar(50) NOT NULL,
  `status` enum('aktif','selesai','belum') DEFAULT 'belum',
  `token` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ujian`
--

INSERT INTO `ujian` (`id`, `judul_ujian`, `id_mapel`, `tanggal_ujian`, `waktu_mulai`, `durasi`, `kelas`, `status`, `token`) VALUES
(2, 'IPA', 1, '2025-08-20', '09:00:00', 60, 'XII', 'aktif', 'YP1B75'),
(5, 'PAI', 3, '2025-08-21', '08:00:00', 60, 'XII', 'aktif', 'ZN3XAR'),
(6, 'MATEMATIKA', 2, '2025-08-21', '09:00:00', 60, 'XII', 'aktif', '2HW4OS'),
(8, 'PAI ', 3, '2025-08-23', '08:00:00', 120, 'XI', 'aktif', 'J7ZU2F'),
(10, 'Matematika - Bisnis', 4, '2025-08-23', '12:00:00', 60, 'X', 'aktif', 'OXYQJG');

-- --------------------------------------------------------

--
-- Table structure for table `ujian_progress`
--

CREATE TABLE `ujian_progress` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ujian_id` int(11) NOT NULL,
  `soal_id` int(11) NOT NULL,
  `jawaban` text DEFAULT NULL,
  `waktu_tersisa` int(11) DEFAULT NULL,
  `terakhir_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ujian_progress`
--

INSERT INTO `ujian_progress` (`id`, `user_id`, `ujian_id`, `soal_id`, `jawaban`, `waktu_tersisa`, `terakhir_update`) VALUES
(1, 12, 0, 0, '', 0, '2025-09-03 01:05:20'),
(2, 12, 8, 74, 'A', 0, '2025-09-03 02:01:24'),
(3, 12, 8, 74, 'A', 0, '2025-09-03 02:01:30'),
(4, 12, 8, 78, 'B', 0, '2025-09-03 02:04:54'),
(5, 12, 8, 78, 'B', 0, '2025-09-03 02:06:07'),
(6, 12, 8, 78, 'B', 0, '2025-09-03 02:16:00'),
(7, 12, 8, 74, 'D', 0, '2025-09-04 00:15:23'),
(8, 12, 8, 74, 'D', 0, '2025-09-04 00:15:37'),
(9, 12, 8, 74, 'D', 0, '2025-09-04 00:22:41'),
(10, 12, 8, 74, 'D', 0, '2025-09-04 00:33:45'),
(11, 12, 8, 74, 'D', 0, '2025-09-04 00:39:32'),
(12, 12, 8, 63, 'C', 0, '2025-09-04 00:39:35'),
(13, 12, 8, 69, 'D', 0, '2025-09-04 00:39:38'),
(14, 12, 8, 73, 'D', 0, '2025-09-04 00:40:14'),
(15, 12, 8, 79, 'B', 0, '2025-09-04 00:40:17'),
(16, 12, 8, 66, 'A', 0, '2025-09-04 00:40:20'),
(17, 12, 8, 76, 'D', 0, '2025-09-04 00:40:23'),
(18, 12, 8, 67, 'D', 0, '2025-09-04 00:40:26'),
(19, 12, 8, 65, 'A', 0, '2025-09-04 00:40:29'),
(20, 12, 8, 70, 'D', 0, '2025-09-04 00:40:32'),
(21, 12, 8, 68, 'B', 0, '2025-09-04 00:40:36'),
(22, 12, 8, 75, 'A', 0, '2025-09-04 00:40:43'),
(23, 12, 8, 71, 'D', 0, '2025-09-04 00:40:46'),
(24, 12, 8, 72, 'C', 0, '2025-09-04 00:40:50'),
(25, 12, 8, 64, 'D', 0, '2025-09-04 00:40:52'),
(26, 12, 8, 78, 'A', 0, '2025-09-04 00:40:56'),
(27, 12, 8, 62, 'D', 0, '2025-09-04 00:40:59'),
(28, 12, 8, 80, 'C', 0, '2025-09-04 00:41:02'),
(29, 12, 8, 61, 'D', 0, '2025-09-04 00:41:05'),
(30, 12, 8, 77, 'B', 0, '2025-09-04 00:41:08'),
(31, 12, 8, 75, 'C', 0, '2025-09-08 00:34:09'),
(32, 12, 8, 68, 'D', 0, '2025-09-08 00:34:11'),
(33, 12, 8, 69, 'C', 0, '2025-09-08 00:34:14'),
(34, 12, 8, 78, 'D', 0, '2025-09-08 00:34:17'),
(35, 12, 8, 76, 'A', 0, '2025-09-08 00:34:20'),
(36, 12, 8, 79, 'D', 0, '2025-09-08 00:34:23'),
(37, 12, 8, 80, 'C', 0, '2025-09-08 00:34:26'),
(38, 12, 8, 61, 'D', 0, '2025-09-08 00:34:29'),
(39, 12, 8, 67, 'D', 0, '2025-09-08 00:34:31'),
(40, 12, 8, 66, 'D', 0, '2025-09-08 00:34:35'),
(41, 12, 8, 64, 'C', 0, '2025-09-08 00:34:38'),
(42, 12, 8, 77, 'D', 0, '2025-09-08 00:34:41'),
(43, 12, 8, 74, 'A', 0, '2025-09-08 00:34:43'),
(44, 12, 8, 72, 'D', 0, '2025-09-08 00:34:47'),
(45, 12, 8, 65, 'D', 0, '2025-09-08 00:34:50'),
(46, 12, 8, 63, 'B', 0, '2025-09-08 00:34:53'),
(47, 12, 8, 70, 'D', 0, '2025-09-08 00:34:56'),
(48, 12, 8, 71, 'B', 0, '2025-09-08 00:34:59'),
(49, 12, 8, 62, 'D', 0, '2025-09-08 00:35:02'),
(50, 12, 8, 73, 'A', 0, '2025-09-08 00:35:05'),
(51, 12, 8, 75, 'C', 0, '2025-09-08 00:38:57'),
(52, 12, 8, 74, 'D', 0, '2025-09-08 00:39:03'),
(53, 12, 8, 80, 'A', 0, '2025-09-08 00:40:16'),
(54, 12, 8, 63, 'B', 0, '2025-09-08 00:40:18'),
(55, 12, 8, 74, 'C', 0, '2025-09-08 00:40:21'),
(56, 12, 8, 77, 'D', 0, '2025-09-08 00:40:24'),
(57, 12, 8, 64, 'C', 0, '2025-09-08 00:40:28'),
(58, 12, 8, 69, 'D', 0, '2025-09-08 00:40:34'),
(59, 12, 8, 67, 'D', 0, '2025-09-08 00:40:38'),
(60, 12, 8, 65, 'C', 0, '2025-09-08 00:40:42'),
(61, 12, 8, 79, 'B', 0, '2025-09-08 00:40:46'),
(62, 12, 8, 73, 'C', 0, '2025-09-08 00:40:50'),
(63, 12, 8, 78, 'D', 0, '2025-09-08 00:40:54'),
(64, 12, 8, 61, 'D', 0, '2025-09-08 00:40:57'),
(65, 12, 8, 75, 'A', 0, '2025-09-08 00:41:02'),
(66, 12, 8, 76, 'D', 0, '2025-09-08 00:41:05'),
(67, 12, 8, 71, 'D', 0, '2025-09-08 00:41:09'),
(68, 12, 8, 62, 'D', 0, '2025-09-08 00:41:11'),
(69, 12, 8, 66, 'D', 0, '2025-09-08 00:41:15'),
(70, 12, 8, 72, 'A', 0, '2025-09-08 00:41:18'),
(71, 12, 8, 68, 'D', 0, '2025-09-08 00:41:20'),
(72, 12, 8, 70, 'D', 0, '2025-09-08 00:41:23'),
(73, 3, 2, 5, 'A', 0, '2025-09-16 13:20:47'),
(74, 3, 2, 9, 'A', 0, '2025-09-25 00:52:50'),
(75, 3, 2, 16, 'D', 0, '2025-09-25 00:52:56'),
(76, 3, 2, 7, 'C', 0, '2025-09-25 00:53:04'),
(77, 3, 2, 2, 'A', 0, '2025-09-25 00:54:14'),
(78, 3, 2, 15, 'D', 0, '2025-09-25 00:54:17'),
(79, 3, 2, 14, 'C', 0, '2025-09-25 00:54:20'),
(80, 3, 2, 19, 'A', 0, '2025-09-25 00:58:19'),
(81, 3, 2, 19, 'A', 0, '2025-09-25 00:58:31'),
(82, 3, 2, 19, 'A', 0, '2025-09-25 00:59:41'),
(83, 3, 2, 14, 'C', 0, '2025-09-25 01:00:04'),
(84, 3, 2, 19, 'A', 0, '2025-09-25 01:01:55'),
(85, 3, 2, 2, 'A', 0, '2025-09-25 01:03:18'),
(86, 3, 2, 2, 'A', 0, '2025-09-25 01:06:52'),
(87, 3, 2, 15, 'D', 0, '2025-09-25 01:09:57'),
(88, 3, 2, 15, 'D', 0, '2025-09-25 01:11:36'),
(89, 3, 2, 13, 'C', 0, '2025-09-25 01:12:12'),
(90, 3, 2, 12, 'D', 0, '2025-09-25 01:12:16'),
(91, 3, 2, 7, 'A', 0, '2025-09-25 01:12:19'),
(92, 3, 2, 9, 'D', 0, '2025-09-25 01:12:22'),
(93, 3, 2, 1, 'A', 0, '2025-09-25 01:12:27'),
(94, 3, 2, 4, 'B', 0, '2025-09-25 01:12:31'),
(95, 3, 2, 5, 'D', 0, '2025-09-25 01:12:36'),
(96, 3, 2, 8, 'A', 0, '2025-09-25 01:12:39'),
(97, 3, 2, 17, 'C', 0, '2025-09-25 01:12:43'),
(98, 3, 2, 16, 'A', 0, '2025-09-25 01:12:47'),
(99, 3, 2, 11, 'C', 0, '2025-09-25 01:12:50'),
(100, 3, 2, 10, 'D', 0, '2025-09-25 01:12:54'),
(101, 3, 2, 3, 'A', 0, '2025-09-25 01:13:00'),
(102, 3, 2, 6, 'D', 0, '2025-09-25 01:13:04'),
(103, 3, 2, 20, 'D', 0, '2025-09-25 01:13:08'),
(104, 3, 2, 14, 'C', 0, '2025-09-25 01:13:15'),
(105, 3, 2, 2, 'A', 0, '2025-09-25 01:13:21'),
(106, 3, 2, 18, 'B', 0, '2025-09-25 01:13:27');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `level` enum('admin','guru','siswa') DEFAULT NULL,
  `tingkatan` varchar(40) DEFAULT NULL,
  `kelas` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `username`, `password`, `level`, `tingkatan`, `kelas`) VALUES
(1, 'Asep', 'Asep', '$2y$10$NwcpGkwwK460l4T9wB8XveEsLJ/Ia9JtxdACFqAiXnCNOKE18hVxC', 'guru', NULL, 'PAI'),
(2, 'Udin', 'udin', '$2y$10$7RXfmH7aEt9vQmM4VJ3jp.aE0jy784YkY3cMQVWhY.AQIAXVq1q7y', 'guru', NULL, 'IPA'),
(3, 'Fahrel', 'fahrel', '$2y$10$bn5rV6AM4lvJVwHjAl.SjOSScYlJRQ19/9y2Zc9HXjeBwEU5sKBZW', 'siswa', 'XII', 'XII PPLG 1'),
(4, 'Dika', 'Dika', '$2y$10$37qnoR8L52aE80c8E5z9.emd.gTM72pfcxdEcBZt72/Ja6rGn5U6y', 'siswa', 'XII', 'XII PPLG 1'),
(5, 'Jamaludin', 'jamaludin', '$2y$10$dV8z9S4eiRfVlbw0EdiOEOR6By/BeITk.CB/iv2u0fW5WTKJ1.Z42', 'siswa', 'XII', 'XII TJKT 1'),
(6, 'Asep', 'asep12', '$2y$10$/vbJ2epEtxiuM0rRa7jVzOGcv3pRVLwviXP4tSNP80fA2NuMO5kVi', 'siswa', 'XII', 'XII TJKT 2'),
(7, 'Kael', 'kael12', '$2y$10$b0SvC86.x05uSIyL5Z/MAO3iFPaGHfEfO.jGaCmPBLVW9VSO1JMNK', 'guru', NULL, 'Matematika'),
(8, 'Fadhil Ahmad Zailani', 'Fadhil', '$2y$10$OI/XlPz13GZxwKS5MROVKu1oRjRF8B8LIe8PqGe6FP.IOcCEUfD.K', 'siswa', 'XII', 'XII PPLG 1'),
(9, 'M.Hafiz Hendry', 'M.Hafiz', '$2y$10$JzfHbb3KjaI7o0S0w45T6eoRfa1eWAR32Leu0H.iru7ns3r9D1RFe', 'siswa', 'XII', 'XII PPLG 1'),
(10, 'Arel Firyosakil', 'Arel', '$2y$10$i0S.Wjc8CK9SfmUg/19ms.ZUJKh4lY1A9.CkSaCz3m1UoJN7M3eHu', 'siswa', 'XII', 'XII PPLG 1'),
(11, 'Testin123', 'test', '$2y$10$mooQjw/AuqtbC7T.R54tiOQ01wnSUK5Xh7QBcGJYaZ.swCGQK9lGO', 'siswa', 'XII', 'XII PPLG 1'),
(12, 'Forma Keyran', 'Forma', '$2y$10$zDCG.zBBQK091Jz/jCW3pe9YMsiddzvTCLtrI5olOq0oMK16mpRym', 'siswa', 'XI', 'XI PPLG 1'),
(13, 'Admin', 'Admin', 'admin123', 'admin', NULL, NULL),
(14, 'Ara', 'Arabocil', '$2y$10$ww8OwB8IQHcLT81aVIJe3.hl5pZHvhYbfPfqfr9Q3gF8/Av9/wVOW', 'guru', '', ''),
(15, 'Firmansyah', 'Firmansyah', '$2y$10$SjQlTZ/FuOB.6.VqtAm3zOT0XWFdyYf0TZScc3Kh3VwHcKf/uF4ee', 'siswa', 'X', 'X PPLG 1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  ADD PRIMARY KEY (`id_hasil`),
  ADD UNIQUE KEY `unique_hasil` (`id_ujian`,`id_siswa`),
  ADD KEY `id_siswa` (`id_siswa`);

--
-- Indexes for table `jawaban`
--
ALTER TABLE `jawaban`
  ADD PRIMARY KEY (`id_jawaban`),
  ADD UNIQUE KEY `unique_jawaban` (`id_ujian`,`id_soal`,`id_siswa`),
  ADD KEY `id_soal` (`id_soal`),
  ADD KEY `id_siswa` (`id_siswa`);

--
-- Indexes for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_ujian` (`id_ujian`),
  ADD KEY `id_siswa` (`id_siswa`),
  ADD KEY `id_soal` (`id_soal`);

--
-- Indexes for table `mapel`
--
ALTER TABLE `mapel`
  ADD PRIMARY KEY (`id_mapel`),
  ADD KEY `id_guru` (`id_guru`);

--
-- Indexes for table `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`id_soal`),
  ADD KEY `id_mapel` (`id_mapel`);

--
-- Indexes for table `ujian`
--
ALTER TABLE `ujian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_mapel` (`id_mapel`);

--
-- Indexes for table `ujian_progress`
--
ALTER TABLE `ujian_progress`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jawaban`
--
ALTER TABLE `jawaban`
  MODIFY `id_jawaban` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=723;

--
-- AUTO_INCREMENT for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id_mapel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `soal`
--
ALTER TABLE `soal`
  MODIFY `id_soal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `ujian`
--
ALTER TABLE `ujian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `ujian_progress`
--
ALTER TABLE `ujian_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  ADD CONSTRAINT `hasil_ujian_ibfk_1` FOREIGN KEY (`id_ujian`) REFERENCES `ujian` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hasil_ujian_ibfk_2` FOREIGN KEY (`id_siswa`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jawaban`
--
ALTER TABLE `jawaban`
  ADD CONSTRAINT `jawaban_ibfk_1` FOREIGN KEY (`id_ujian`) REFERENCES `ujian` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jawaban_ibfk_2` FOREIGN KEY (`id_soal`) REFERENCES `soal` (`id_soal`) ON DELETE CASCADE,
  ADD CONSTRAINT `jawaban_ibfk_3` FOREIGN KEY (`id_siswa`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  ADD CONSTRAINT `jawaban_siswa_ibfk_1` FOREIGN KEY (`id_ujian`) REFERENCES `ujian` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jawaban_siswa_ibfk_2` FOREIGN KEY (`id_siswa`) REFERENCES `user` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jawaban_siswa_ibfk_3` FOREIGN KEY (`id_soal`) REFERENCES `soal` (`id_soal`) ON DELETE CASCADE;

--
-- Constraints for table `mapel`
--
ALTER TABLE `mapel`
  ADD CONSTRAINT `mapel_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `user` (`id`);

--
-- Constraints for table `soal`
--
ALTER TABLE `soal`
  ADD CONSTRAINT `soal_ibfk_1` FOREIGN KEY (`id_mapel`) REFERENCES `mapel` (`id_mapel`);

--
-- Constraints for table `ujian`
--
ALTER TABLE `ujian`
  ADD CONSTRAINT `ujian_ibfk_1` FOREIGN KEY (`id_mapel`) REFERENCES `mapel` (`id_mapel`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
