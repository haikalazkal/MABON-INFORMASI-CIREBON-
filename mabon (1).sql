-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 06, 2026 at 04:28 AM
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
-- Database: `mabon`
--

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `id_artikel` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  `views` int(11) DEFAULT 0,
  `status` enum('publish','draft') DEFAULT 'publish'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `artikel`
--

INSERT INTO `artikel` (`id_artikel`, `judul`, `isi`, `gambar`, `id_kategori`, `tanggal`, `views`, `status`) VALUES
(1, 'Banjir Meluas di Kota Cirebon, Kalijaga Terendam Hingga 80 cm dan BPBD  Terus Lakukan Penanganan', '\r\nSelasa 23-12-2025,20:21 WIB\r\nReporter: Dedi Haryadi|Editor: Moh Junaedi\r\nBanjir Meluas di Kota Cirebon, Kalijaga Terendam Hingga 80 cm dan BPBD Terus Lakukan Penanganan\r\nTim BPBD Kota Cirebon berada di lokasi banjir wilayah Kelurahan Kalijaga, Kota Cirebon, Selasa (23/12/2025).-DEDI HARYADI-RADARCIREBON.COM\r\n\r\nCIREBON, RADARCIREBON.COM - Banjir yang melanda Kota Cirebon hari ini, Selasa, 23, Desember 2025, bukan hanya merendam di Kampung Penyuken, di sejumlah titik di Kelurahan Kalijaga pun terdampak banjir.\r\n\r\nHingga Selasa 23 Desember 2025 akibat hujan dengan intensitas deras masih terjadi, dua lokasi tersebut terendam banjir.\r\n\r\nPetugas Badan Penanggulangan Bencana Daerah (BPBD) Kota Cirebon yang di lokasi masih terus melakukan penanganan di dua lokasi tersebut.\r\n\r\nDikonfirmasi radarcirebon.com melalui pesan singkat WhatsApp, Kepala Pelaksana (Kalak) Badan Penanggulangan Bencana Daerah (BPBD) Kota Cirebon, Andi Wibowo mengatakan, banjir masih menggenangi Kampung Penyuken dan sejumlah titik di Kelurahan Kalijaga.\r\n\r\nBACA JUGA:Kerap Diterjang Banjir, FIC Desak Pemkab Cirebon Rilis Peta Rawan Bencana\r\n\r\nBACA JUGA:Karangasem Plumbon Banjir, Air Masuk ke Rumah Warga\r\n\r\nBACA JUGA:Hujan Deras Bikin Tembok SMPN 2 Sumber Ambruk! Warga Kaget Suara Roboh Menggelegar!\r\n\r\n\"Ketinggian air di wilayah Kelurahan Kalijaga saat ini mencapai 80 centimeter,\" katanya.\r\n\r\nAndi menyebutkan, tim BPBD Kota Cirebon sudah melakukan survei ke sejumlah titik lokasi warga terdampak banjir.\r\n\r\n\"Sementara warga yang terdampak banjir kondisinya aman dan mudah-mudahan perkembangannya semakin membaik. Kami akan laporkan kembali perkembangan selanjutnya,\" sebutnya.\r\n\r\nDiberitakan sebelumnya, hujan dengan intensitas cukup deras yang mengguyur wilayah Kota Cirebon membuat sejumlah tempat mengalami kebanjiran, Selasa 23 Desember 2025.\r\n\r\nSalah satunya yang mengalami banjir yakni di Kampung Penyuken, Kecamatan Kesambi, Kota Cirebon.\r\n\r\nKetinggian air banjir yang terjadi di Kampung Penyuken setinggi paha kaki orang dewasa. Menerima laporan adanya banjir, petugas BPBD Kota Cirebon langsung terjun ke lokasi.', '1775440739_Gemini_Generated_Image_y5esrzy5esrzy5es.png', 1, '2026-04-06 08:58:59', 0, 'publish'),
(2, 'PELATIHAN PEMULASARAN JENAZAH MASYARAKAT WILAYAH KECAMATAN KEJAKSAN KOTA CIREBON', '\r\nSetiap insan akan kembali kepada sang pencipta. Melalui pemulasaran Jenazah, kita belajar tentang keikhlasan, penghormatan, dan kasih sayang terakhir untuk sesama.\r\nMUI Kecamatan Kejaksan menyelenggarakan Pelatihan Pemulasaran Jenazah masyarakat wilayah Kecamatan Kejaksan pada hari selasa, 13 Januari 2026 di Aula Pangeran Kejaksan Kecamatan Kejaksan Kota Cirebon.\r\nGambar\r\nDalam kegiatan ini diisi oleh narasumber dari MUI Kecamatan Kejaksan. Pelatihan ini berlangsung selama 4 jam. Materi yang disampaikan pada pelatihan pemulasaran Jenazah diantaranya tentang Tata cara dan adab pemulasaran Jenazah. \r\nCamat Kejaksan, Achmad Muhaimin, SSTP, MH. mengatakan \"Saat kita melakukan Pemulasaran Jenazah, ment﻿al kita harus siap dan totalitas ketika menghadapi Jenazah dengan berbagai macam seperti yang sakit, kecelakaan, ditemukan meninggal dunia sudah lebih dari seminggu dan sebagainya\". \r\n\r\nGambar\r\nCamat Kejaksan menegaskan bahwa Peserta yang mengikuti Pelatihan Pemulasaran Jenazah masyarakat wilayah Kecamatan Kejaksan akan mendapatkan Sertifikat pelatihan', '1775440809_8330f5e0-d9af-4733-8541-67b9c9d28378.jpg', 2, '2026-04-06 09:00:09', 0, 'publish'),
(3, 'Aksi Peduli Lingkungan Bersama Camat Lemahwungkuk', 'Kota Cirebon – Dalam upaya menjaga kebersihan lingkungan dan mencegah terjadinya banjir, Kelurahan Panjunan Bersama Kecamatan Lemahwungkuk, Kota Cirebon menggelar kegiatan bersih-bersih Sungai Sukalila pada Kamis, 19 Maret 2026.\r\n\r\nKegiatan ini melibatkan berbagai unsur masyarakat, mulai dari aparatur kelurahan, warga setempat, hingga unsur lembaga kemasyarakatan. Dengan semangat gotong royong, para peserta membersihkan sampah dan material yang menghambat aliran sungai di sepanjang bantaran Sungai Sukalila.\r\n\r\nCamat Lemahwungkuk menyampaikan bahwa kegiatan ini merupakan bentuk kepedulian bersama terhadap lingkungan, khususnya dalam menjaga kebersihan sungai. Selain itu, aksi ini juga bertujuan untuk meningkatkan kesadaran warga agar tidak membuang sampah sembarangan, terutama ke aliran sungai.\r\n\r\nGambar\r\n\r\n“Kegiatan ini tidak hanya sekadar membersihkan sungai, tetapi juga sebagai edukasi bagi masyarakat agar lebih peduli terhadap lingkungan sekitar,” ujarnya.\r\n\r\nMelalui kegiatan ini, diharapkan tercipta lingkungan yang lebih bersih, sehat, dan nyaman, serta memperkuat sinergi antara pemerintah dan masyarakat dalam menjaga kelestarian lingkungan.\r\n\r\nGambar\r\n\r\n \r\n\r\n\r\n\r\n\r\n\r\n', '1775442419_2cd531ae-1f2a-41ce-b529-ec98234a97d8.png', 5, '2026-04-06 09:02:03', 0, 'publish'),
(4, 'Lurah Kesambi Monitoring dan Lakukan Penanganan Sementara Jalan Rusak di Jl. Dr. Sutomo', 'Eko Saputra Siregar, S.STP., M.A.P selaku Lurah Kesambi turun langsung melakukan monitoring kondisi jalan rusak di wilayah Jl. Dr. Sutomo, Kelurahan Kesambi, Kecamatan Kesambi, Kota Cirebon.\r\n\r\nDalam kegiatan tersebut, Lurah Kesambi bersama Satgas Kebersihan Kelurahan Kesambi meninjau sejumlah titik jalan yang mengalami kerusakan dan berlubang. Sebagai langkah cepat dan tanggap, dilakukan penambalan sementara menggunakan tanah galian guna meminimalisir potensi kecelakaan bagi warga masyarakat yang melintas di lokasi tersebut.\r\n\r\nGambar\r\n\r\nPenanganan sementara ini dilakukan sebagai upaya darurat sembari menunggu tindak lanjut perbaikan permanen dari instansi terkait. Langkah tersebut merupakan bentuk kepedulian dan komitmen Pemerintah Kelurahan Kesambi dalam menjaga keselamatan, kenyamanan, serta keamanan para pengguna jalan.\r\n\r\nDiharapkan dengan adanya tindakan cepat ini, aktivitas masyarakat dapat berjalan lebih lancar dan aman, serta risiko kecelakaan akibat jalan berlubang dapat diminimalisir.', '1775442444_87505265-c42a-4769-be94-a1cb56502a4d.png', 4, '2026-04-06 09:03:32', 0, 'publish'),
(5, 'Kecamatan Pekalipan Gelar Pembinaan dan Monitoring Database LKK Se-Kecamatan', 'Pekalipan – Dalam rangka mewujudkan tertib administrasi dan pendataan Lembaga Kemasyarakatan Kelurahan (LKK) yang akurat, Kecamatan Pekalipan melalui Seksi Pemerintahan Umum menggelar kegiatan Pembinaan Kelurahan dan Monitoring Administrasi Database LKK se-Kecamatan Pekalipan.\r\n\r\n\r\n\r\nKegiatan yang berlangsung di Kantor Wilayah Kecamatan Pekalipan pada 31 Maret 2026 sampai 01 April 2026 ini dihadiri oleh Kasie Pemerintahan Umum Kecamatan Pekalipan dan Juga Kasie Pemerintahan Umum & Trantib Sekelurahan Pekalipan\r\n\r\nGambar\r\n\r\nKasie Pemerintahan Umum, Fie Hasby Maulana, SE, dalam sambutannya menyampaikan bahwa pembinaan ini merupakan langkah strategis untuk memastikan validitas data LKK yang menjadi dasar perencanaan dan pelayanan publik.\r\n\r\n\r\n\r\n“Data yang tertib dan terintegrasi akan memudahkan koordinasi antar lembaga serta meningkatkan kualitas pelayanan kepada masyarakat. Kami berharap seluruh kelurahan dapat berkomitmen menjaga akurasi data LKK masing-masing,” ujar Kasie Pemerintahan.\r\n\r\n\r\n\r\nKasi Pemerintahan Umum Kecamatan Pekalipan Juga memaparkan bahwa kegiatan ini mencakup dua agenda utama, yaitu pembinaan kelembagaan LKK dan monitoring terhadap administrasi database. Monitoring dilakukan untuk mengecek kesesuaian data di lapangan dengan database yang ada, serta memberikan pendampingan teknis bagi operator kelurahan.\r\n\r\n\r\n\r\n“Kami menemukan beberapa poin yang perlu dibenahi, mulai dari kelengkapan dokumen hingga sinkronisasi data. Dengan adanya pembinaan ini, diharapkan seluruh LKK se-Kecamatan Pekalipan dapat memiliki database yang rapi, valid, dan siap digunakan untuk berbagai keperluan administrasi pemerintahan,” jelasnya.\r\n\r\nGambar\r\n\r\nKegiatan berlangsung dengan interaktif, di mana peserta mendapat kesempatan untuk berkonsultasi langsung terkait permasalahan administrasi yang dihadapi. Ke depan, Kecamatan Pekalipan berkomitmen untuk terus melakukan pendampingan secara berkala guna memastikan tertib administrasi LKK di seluruh wilayah.\r\n\r\n\r\n\r\nDengan terlaksananya kegiatan ini, diharapkan sinergi antara Kecamatan, Kelurahan, dan LKK semakin kuat dalam mendukung pembangunan dan pelayanan masyarakat di Kecamatan Pekalipan.\r\n\r\n', '1775442455_54f75dfa-63d0-4fa4-bd15-b263d9d09030.jpg', 3, '2026-04-06 09:05:14', 0, 'publish');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `gambar`) VALUES
(1, 'Kecamatan Harjamukti', 'logo kota cirebon.jpg'),
(2, 'Kecamatan Kejaksan', 'logo kota cirebon.jpg'),
(3, 'Kecamatan Pekalipan', 'logo kota cirebon.jpg'),
(4, 'Kecamatan Kesambi', 'logo kota cirebon.jpg'),
(5, 'Kecamatan Lemahwungkuk', 'logo kota cirebon.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `staf`
--

CREATE TABLE `staf` (
  `id_staf` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staf`
--

INSERT INTO `staf` (`id_staf`, `username`, `password`) VALUES
(1, 'admin', 'admin123'),
(2, 'admin1', 'admin111'),
(6, 'adminRil', '0192023a7bbd73250516f069df18b500');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id_artikel`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `staf`
--
ALTER TABLE `staf`
  ADD PRIMARY KEY (`id_staf`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id_artikel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `staf`
--
ALTER TABLE `staf`
  MODIFY `id_staf` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
