-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 15 Okt 2025 pada 00.02
-- Versi server: 10.6.22-MariaDB
-- Versi PHP: 8.3.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kehutana_hmktub`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Data tabel `admin` sengaja tidak disertakan (berisi email & hash password).
-- Buat admin pertama dengan: INSERT INTO admin (name,email,password) VALUES ('Admin','email@contoh.com', '<hasil password_hash("...", PASSWORD_BCRYPT)>');
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `information`
--

CREATE TABLE `information` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `information`
--

INSERT INTO `information` (`id`, `title`, `description`, `photo`, `created_at`) VALUES
(8, 'Selamat Datang Mahasiswa Baru Kehutanan Brawijaya!', 'Selamat atas pencapaiannya. Kini, kalian telah resmi menjadi bagian dari keluarga besar Program Studi Kehutanan FP UB. Bersiaplah untuk menjelajah ilmu, menjaga hutan, dan menciptakan masa depan yang gemilangâœ¨\r\n\r\nSilahkan mengisi form pendataan melalui link berikut: \r\n\r\nhttps://docs.google.com/forms/d/e/1FAIpQLSfukXPt7T8AkdhEV-5YV4gPC7jUbvy60qNuGgXCHihUXjfioA/viewform?usp=header\r\n\r\nSelamat Berjuang dan Berkarya di Kampus Biru Kebanggaan, Salam Hangat dari Kami Sang Penghuni Hutan Rimbaâ€¼\r\n\r\nSalam LestariðŸŒ³ðŸŒ³ðŸŒ³\r\n\r\nContact person:\r\n089505088240 (Mbak Lili)\r\n085853528748 (Mbak Yosra)\r\n082111509549Â (BangÂ Kevin)', 'information/1759698513_swetalert.shtml', '2025-08-18 10:17:17'),
(13, 'Sosialisasi Sylva Indonesia 2025', 'Himpunan Mahasiswa Kehutanan Universitas Brawijaya menyelanggarakan Sosialisasi Sylva Indonesia 2025 yang diinisiasi oleh departemen Hubungan Luar, dengan memperkenalkan Rapat Kerja Nasional (RAKERNAS), Progam Latihan Kepemimpinan SLYVA Indonesia (LKSI), dan Pelatihan mahasiswa Kehutanan Indonesia (PMKI) kepada mahasiswa kehutanan universitas brawijaya dalam mengembangkan kapasistas kepemimpinan di bidang kehutanan dan lingkungan. Slyva Indonesia merupakan ajang pelatihan kepemimpinan tingkat nasional yang di selenggarakan secara rutin dengan memerikan kesempatan kepada mahasiswa kehutanan di seluruh indonesia untuk berdisukusi, belajar, dan praktisi kehutanan dengan sekarangkaian kepelatihan, workshop dan diskusi. Kegiatan sosialisasi SLYVA Indonesia 2025 ini menjadi momentum dalam mengenalkan dan memotivasi mahasiswa agar lebih aktif mengembangkan kemampuan kepemimpinan, sekaligus memperkuat jaringan antar fakultas kehutanan dan organisasi mahasiswa di seluruhÂ Indonesia (29 Agustus 2025)', 'information/1757575271_sdiajiiddd.png', '2025-09-11 07:21:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `merchandise`
--

CREATE TABLE `merchandise` (
  `id` int(11) NOT NULL,
  `merch_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `merchandise`
--

INSERT INTO `merchandise` (`id`, `merch_name`, `price`, `description`, `created_at`) VALUES
(11, 'Vest Sylva Kehutanan Brawijaya', 165000.00, '* setiap penambahan size x (+10.000) * â size chart tercantum di gform https://docs.google.com/forms/d/e/1FAIpQLSdt2kMuR7ap209BF6SgZc-OBz1gnBO7XlZdArxgxkbVHXv6LQ/viewform?usp=header', '2025-09-01 16:26:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `merchandise_images`
--

CREATE TABLE `merchandise_images` (
  `id` int(11) NOT NULL,
  `merch_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `merchandise_images`
--

INSERT INTO `merchandise_images` (`id`, `merch_id`, `image_path`) VALUES
(14, 11, 'merchandise/1756743981_WhatsApp Image 2025-08-31 at 4.15.23 PM.jpeg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `merchandise_sizes`
--

CREATE TABLE `merchandise_sizes` (
  `id` int(11) NOT NULL,
  `merch_id` int(11) NOT NULL,
  `size` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `merchandise_sizes`
--

INSERT INTO `merchandise_sizes` (`id`, `merch_id`, `size`) VALUES
(32, 11, 'S, M, L, XL, XXL');

-- --------------------------------------------------------

--
-- Struktur dari tabel `program`
--

CREATE TABLE `program` (
  `id` int(11) NOT NULL,
  `program_name` varchar(255) DEFAULT NULL,
  `program_place` varchar(50) DEFAULT NULL,
  `program_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `program`
--

INSERT INTO `program` (`id`, `program_name`, `program_place`, `program_date`, `description`, `photo`, `created_at`) VALUES
(10, 'Upgrading', 'Bumitama G.B Lantai 5', '2025-05-22', 'Himpunan Mahasiswa Kehutanan Fakultas Pertanian Universitas Brawijaya periode 2025 telah menyelenggarakan kegiatan Upgrading Kepengurusan sebagai langkah awal memperkuat struktur internal organisasi. Kegiatan ini mengusung tema \"Lead, Manage, Organize: Meningkatkan Kapasitas Diri untuk Himpunan\" yang berfokus pada pengembangan potensi anggota dalam memimpin, mengelola, dan mengorganisasi, guna menciptakan lingkungan kerja yang solid dan produktif. Upgrading ini dirancang sebagai wadah peningkatan kualitas individu dan kolaborasi tim, agar setiap anggota dapat memahami serta menjalankan perannya secara optimal dalam kepengurusan.  Pada kegiatan ini, pengurus mendapatkan tiga materi utama, yaitu Keorganisasian, Kepemimpinan, dan Manajemen Waktu, yang disampaikan oleh para pemateri inspiratif. Mereka adalah Kak Muhammad Ghifari Aulia selaku Wakil Presiden Eksekutif Mahasiswa Universitas Brawijaya periode 2025/2026, Kak Agista Nanda Prasetya sebagai Presiden BEM FP UB periode 2025/2026, serta Kak Aldian Adam Faris yang merupakan mahasiswa aktif Program Studi Kehutanan sekaligus menjabat sebagai Wakil Presiden BEM FP UB periode 2025/2026. Kehadiran para pemateri ini diharapkan mampu memberikan wawasan dan motivasi bagi seluruh peserta dalam mengembangkan kapasitas diri sebagai pengurus Himpunan yang berintegritas dan profesional.', 'program/1754982018_DSC03700 (1).jpg', '2025-03-21 15:57:07'),
(11, 'EcoVerse: Forestry Showcase', 'Bumitama G.B Lantai 5 dan Teras GS', '2025-05-24', 'EcoVerse: Forestry Showcase Eksplorasi Intelektual Kehutanan  Malang, 24 Mei 2025-Himpunan Mahasiswa Kehutanan mengadakan Kegiatan EcoVerse:  Forestry Showcase, yaitu rangkaian seminar dan bazar yang memperkenalkan enam kelompok studi di bidang kehutanan meliputi: Sosial Kehutanan, Konservasi Ekosistem, Aerotechnology, Silvikultur, Hasil Hutan, dan Agroforestri.  Kegiatan ini dirancang sebagai ajang eksplorasi intelektual kehutanan bagi mahasiswa angkatan 2024, sekaligus memberikan informasi mengenai program kerja, manfaat, dan keilmuan masing-masing kelompok studi.  Melalui seminar dan bazar interaktif, peserta diharapkan dapat memilih kelompok studi yang sesuai dengan minat dan tujuan akademik mereka.', 'program/1754982312_DSC03842 (1).jpg', '2025-03-21 15:57:26'),
(12, 'Sekolah Administrasi & Sekolah Medkominfo', 'Gedung Sentral Ruang 6.1', '2025-06-14', 'Ruang pembelajaran kolaboratif yang diinisiasi oleh Biro Kesekretariatan dan Biro Medkominfo sebagai bentuk penguatan kapasitas internal Himpunan Mahasiswa Kehutanan.  Melalui kegiatan ini, peserta dibekali pemahaman mengenai tata kelola administrasi organisasi dan strategi pengelolaan media komunikasi yang efektif.  Dari praktik menyusun surat resmi hingga dasar-dasar desain konten, seluruh materi disampaikan secara aplikatif dan kontekstual.  Sekolah ini menjadi langkah awal dalam menciptakan lingkungan organisasi yang lebih tertata, informatif, dan profesional.  Biro Kesekretariatan & Biro Medkominfo HMKT FP UB 2025', 'program/1754982528_WhatsApp Image 2025-08-12 at 2.08.18 PM.jpeg', '2025-08-11 08:58:14'),
(13, 'Audiensi Rimbawan Brawijaya', 'Gedung Sentral Ruang 3.6', '2025-06-21', 'Sebagai bagian dari upaya menciptakan sistem pendidikan yang adaptif dan responsif terhadap kebutuhan mahasiswa, Departemen Pengembangan Sumber Daya Mahasiswa (PSDM) bersama Departemen Advokasi dan Kesejahteraan Mahasiswa (ADVOKESMA) Himpunan Mahasiswa Kehutanan telah menyelenggarakan Audiensi Terbuka Program Studi Kehutanan pada hari Sabtu, 21 Juni 2025.  Kegiatan ini bertujuan untuk: Menyampaikan aspirasi dan permasalahan akademik secara langsung dan Mendapatkan klarifikasi dari pihak pengelola program studi. Beberapa poin yang dibahas meliputi: 1. Layanan ULTKSP 2. Kebijakan Semester Antara 3. Mekanisme Peminatan dan Skripsi 4. Sistem Magang dan Praktik Lapang 5. Evaluasi Kurikulum dan Praktikum 6. Sistem Bimbingan Akademik', 'program/1755011376_WhatsApp Image 2025-08-12 at 10.06.28 PM (1).jpeg', '2025-08-11 09:00:50'),
(14, 'Kembara Rimba S1', 'Pantai Wedi Awu', '2025-06-21', 'Pada tanggal 21-22 Juni 2025, Departemen Sosial Lingkungan HMKT FP UB telah sukses menyelenggarakan kegiatan \"Kembara Rimba Season I\" yang bertempat di Pantai Wedi Awu, Kabupaten Malang.  Kegiatan ini dirancang sebagai media penguatan karakter, solidaritas, serta kecintaan terhadap alam. Tidak hanya menjadi ajang rekreasi, Kembara Rimba membawa nilai-nilai konservasi, kebersamaan, dan kepedulian sosial dalam setiap aktivitasnya.  Melalui kegiatan berkemah, bersih-bersih, hingga diskusi reflektif, mengajak para rimbawan untuk lebih mengenali diri, memahami peran sebagai rimbawan, serta membangun koneksi yang lebih kuat dengan lingkungan dan sesama.  Kami mengucapkan terima kasih yang sebesar-besarnya kepada seluruh peserta, panitia, dan pihak-pihak yang telah mendukung terselenggaranya kegiatan ini. Semoga semangat dari Kembara Rimba menjadi pijakan bagi gerakan sosial-lingkungan selanjutnya!', 'program/1754983479_IMG_20250621_212549 (1).jpg', '2025-08-12 07:22:59'),
(15, 'REHAT: Rimbawan Sehat', 'Gor Mulyakastara', '2025-06-19', 'Menjelang liburan semester, Himpunan Mahasiswa Kehutanan Brawijaya menggelar acara REHAT: Rimbawan Sehat, sebuah kegiatan olahraga bersama yang bertujuan mempererat silaturahmi dan solidaritas antar pengurus. Acara ini dilaksanakan pada Kamis, 19 Juni 2025. Kegiatan ini diikuti oleh setiap departemen dan biro di Himpunan Mahasiswa Kehutanan Brawijaya.  Kegiatan ini berlangsung seru dengan pertandingan antar departemen dan biro, menciptakan suasana kompetisi yang sehat dan menyenangkan. REHAT: Rimbawan Sehat tidak hanya sebagai ajang olahraga, tetapi juga sebagai momen kebersamaan yang mempererat hubungan antar pengurus sebelum menyambut masa liburan.  Departemen Kerumahtanggan sebagai penyelenggara acara ini berharap kegiatan REHAT: Rimbawan Sehat dapat menjadi tradisi tahunan yang mempererat solidaritas dan silaturahmi di kalangan pengurus Himpunan Mahasiswa Kehutanan Brawijaya. Dengan kegiatan ini, diharapkan para pengurus dapat menikmati momen kebersamaan dan meningkatkan semangat kerja sama dalam menjalankan kegiatan Himpunan di masa mendatang.', 'program/1754985492_b02b51ad-f726-492d-a0f2-fbe9b968de29.jpg', '2025-08-12 07:58:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `structure`
--

CREATE TABLE `structure` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `division` varchar(255) DEFAULT NULL,
  `position` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `structure`
--

INSERT INTO `structure` (`id`, `name`, `division`, `position`, `photo`, `created_at`) VALUES
(9, 'Dita Ningtyas Romadhona Putri', 'Badan Pengurus Inti', 'Ketua Umum', 'structure/1754363685_INTRO PENGURUS HMKT 25.png', '2025-03-15 15:51:06'),
(12, 'Amalia Kusumo', 'Badan Pengurus Inti', 'Sekretaris Umum', 'structure/1754363853_INTRO PENGURUS HMKT 25 (1).png', '2025-03-20 21:01:45'),
(13, 'Earlen Alodia', 'Badan Pengurus Inti', 'Bendahara Umum', 'structure/1754367444_mba earlen.png', '2025-03-20 21:02:20'),
(14, 'Aulia Zalfa ', 'Biro Kesekretariatan', 'Kepala Biro', 'structure/1754367489_mba zalfa.png', '2025-03-21 15:15:36'),
(15, 'Mutia Septi', 'Biro Kesekretariatan', 'Anggota', 'structure/1754367507_mutii.png', '2025-03-21 15:17:50'),
(16, 'Auraini Haifa', 'Biro Kesekretariatan', 'Anggota', 'structure/1754367526_ara.png', '2025-03-21 15:21:09'),
(17, 'Anya Aqilah Arisevano', 'Biro Usaha', 'Kepala Biro', 'structure/1754898715_INTRO PENGURUS HMKT 25 (3).png', '2025-03-21 15:21:18'),
(18, 'Ahmad Islahudin', 'Biro Usaha', 'Anggota', 'structure/1754367564_uddin.png', '2025-03-21 15:23:13'),
(19, 'Ratih Cantika', 'Biro Usaha', 'Anggota', 'structure/1754367618_cantika.png', '2025-03-21 15:23:34'),
(20, 'Feranni Meisya Irsantri', 'Biro Medkominfo', 'Kepala Biro', 'structure/1754367639_mba fe.png', '2025-03-21 15:23:50'),
(21, 'Aditya Hafidz', 'Biro Medkominfo', 'Anggota', 'structure/1754367678_aditya h.png', '2025-03-21 15:24:02'),
(22, 'Meyra Az Zahrah', 'Biro Medkominfo', 'Anggota', 'structure/1754367700_mey.png', '2025-03-21 15:48:06'),
(23, 'Revalina Dwi', 'Biro Medkominfo', 'Anggota', 'structure/1754367721_reva.png', '2025-08-05 03:33:50'),
(24, 'Wildan Ilham', 'Biro Medkominfo', 'Anggota', 'structure/1754367752_wildan.png', '2025-08-05 03:34:11'),
(25, 'Hikmah Asmarani Nafisah', 'Hubungan Luar', 'Kepala Departemen', 'structure/1754367774_mba hikmah.png', '2025-08-05 03:34:49'),
(26, 'Raden Muhammad', 'Hubungan Luar', 'Anggota', 'structure/1754367799_raden.png', '2025-08-05 03:35:11'),
(27, 'Jeni Pratiwi', 'Hubungan Luar', 'Anggota', 'structure/1754898795_INTRO PENGURUS HMKT 25 (4).png', '2025-08-05 03:35:32'),
(28, 'Lintang Shafa Oktavia', 'Hubungan Luar', 'Anggota', 'structure/1754367905_lintang.png', '2025-08-05 03:36:42'),
(29, 'Iqlima Aeni Wirmanzah', 'Hubungan Luar', 'Anggota', 'structure/1754367931_iqlima.png', '2025-08-05 03:36:55'),
(30, 'Cahya Daffa', 'PSDM', 'Kepala Departemen', 'structure/1754367949_bang daffa.png', '2025-08-05 03:37:28'),
(31, 'Ikhsan Khoiri Ma\'arif', 'PSDM', 'Anggota', 'structure/1754367985_bang ikhsan.png', '2025-08-05 03:37:40'),
(32, 'Annisa Falih Salsabila', 'PSDM', 'Anggota', 'structure/1754368004_fafa.png', '2025-08-05 03:37:52'),
(33, 'Sefara Caska Sekar Kasih', 'PSDM', 'Anggota', 'structure/1754368031_rara.png', '2025-08-05 03:38:04'),
(34, '  Aril Edith Timothy Silitonga', 'PSDM', 'Anggota', 'structure/1754368055_aril.png', '2025-08-05 03:38:14'),
(35, 'Khalifah Haidar Shafy', 'PSDM', 'Anggota', 'structure/1754368086_haidar.png', '2025-08-05 03:38:27'),
(36, 'Abrao Dos Santos', 'Sosial Lingkungan', 'Kepala Departemen', 'structure/1754368124_bang abrao.png', '2025-08-05 03:39:12'),
(37, 'Mahezza Wijaya Kusumawardhani', 'Sosial Lingkungan', 'Anggota', 'structure/1754368158_king.png', '2025-08-05 03:39:23'),
(38, 'I Nyoman Aditya Nugraha Rikayana', 'Sosial Lingkungan', 'Anggota', 'structure/1754368185_i nyoman aditya.png', '2025-08-05 03:39:34'),
(39, 'Muhammad Nur Latif', 'Sosial Lingkungan', 'Anggota', 'structure/1754368206_latif.png', '2025-08-05 03:39:44'),
(40, 'Farras Daffa Putra Ahmad', 'Sosial Lingkungan', 'Anggota', 'structure/1754368229_mbah daffa.png', '2025-08-05 03:39:56'),
(41, 'Ersa Rohmatus Sholikhah', 'Sosial Lingkungan', 'Anggota', 'structure/1754368254_ersa.png', '2025-08-05 03:40:10'),
(42, 'M Rafly Oktavian', 'Sosial Lingkungan', 'Anggota', 'structure/1754368286_rafly.png', '2025-08-05 03:40:20'),
(43, 'De Airazahra Dihyan Sukma', 'Keprofesian', 'Kepala Departemen', 'structure/1754368325_mba aira.png', '2025-08-05 03:41:12'),
(44, 'Abdurrahman Al Kautsar', 'Keprofesian', 'Anggota', 'structure/1754368417_olan.png', '2025-08-05 03:41:23'),
(45, 'Muhammad Faris Zuhair', 'Keprofesian', 'Anggota', 'structure/1754368441_faris.png', '2025-08-05 03:41:37'),
(46, 'Azra Bilqis Firdausia', 'Keprofesian', 'Anggota', 'structure/1754368464_azra.png', '2025-08-05 03:41:51'),
(47, 'Aaliya Lathifah Zuhra', 'Keprofesian', 'Anggota', 'structure/1754368494_liaaaa.png', '2025-08-05 03:42:10'),
(48, 'Devi Noer Laylie', 'Keprofesian', 'Anggota', 'structure/1754368519_devi.png', '2025-08-05 03:42:23'),
(49, 'A. Hajjar Feruca Juaharo', 'Kerumahtanggaan', 'Kepala Departemen', 'structure/1754368539_mba caca.png', '2025-08-05 03:43:52'),
(50, 'Jihan Salma Tsabitah', 'Kerumahtanggaan', 'Anggota', 'structure/1754368558_mba jihan.png', '2025-08-05 03:44:04'),
(51, 'Nur Anisa', 'Kerumahtanggaan', 'Anggota', 'structure/1754368606_mbak nur.png', '2025-08-05 03:44:17'),
(52, 'Natasya Salsa Sabrina', 'Kerumahtanggaan', 'Anggota', 'structure/1754368632_natasya.png', '2025-08-05 03:44:29'),
(53, 'Qaid Saffa Putra Pratama', 'Kerumahtanggaan', 'Anggota', 'structure/1754368661_qaid.png', '2025-08-05 03:44:40'),
(54, 'M. Haidar Fahmi', 'Kerumahtanggaan', 'Anggota', 'structure/1754368686_fahmi.png', '2025-08-05 03:44:51'),
(55, 'Alisha Kharen Sanjaya', 'Advokesma', 'Kepala Departemen', 'structure/1754368710_mba lili.png', '2025-08-05 03:45:11'),
(56, 'Baiq Zania Sadwarindy Afrianti', 'Advokesma', 'Anggota', 'structure/1754899637_INTRO PENGURUS HMKT 25 (7).png', '2025-08-05 03:45:22'),
(57, 'Kevin Bima Pratama', 'Advokesma', 'Anggota', 'structure/1754368769_kevin.png', '2025-08-05 03:45:35'),
(58, 'Alexandra Laetitia Weninta Purba', 'Advokesma', 'Anggota', 'structure/1754368792_alex.png', '2025-08-05 03:45:48'),
(59, 'Tanti Ellen Angelica Setiawan', 'Advokesma', 'Anggota', 'structure/1754368817_ellen.png', '2025-08-05 03:46:02'),
(60, 'Yosra Wael Arizona', 'Advokesma', 'Anggota', 'structure/1754368845_yosra.png', '2025-08-05 03:46:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `study_group`
--

CREATE TABLE `study_group` (
  `id` int(11) NOT NULL,
  `group_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `pdf` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `study_group`
--

INSERT INTO `study_group` (`id`, `group_name`, `description`, `photo`, `pdf`, `created_at`) VALUES
(3, 'Agroforestri', 'Kelompok studi yang mengkaji pemanfaatan lahan secara lestari dengan menggabungkan kehutanan dan pertanian dari aspek sosial, ekonomi, dan budaya.', 'study_group/1754988214_Desain tanpa judul.png', 'study_group/pdf/1754988214_PPT+KS+AF+2025_compressed-compressed.pdf', '2025-08-12 08:43:36'),
(4, 'Aero-Technology', 'Kelompok studi yang meneliti teknologi kehutanan dan ilmu spasial untuk mendukung kelestarian ekosistem serta efisiensi manajemen hutan.', 'study_group/1742732269_aero_technology.jpg', 'study_group/pdf/1755663566_Profil Kelompok Studi Aero-Technology Program Studi Kehutanan Universitas Brawijaya.pdf', '2025-08-20 04:19:29'),
(5, 'Hasil Hutan', 'Kelompok studi yang mengembangkan minat mahasiswa dalam produksi, pemanfaatan, dan pemasaran hasil hutan secara berkelanjutan.', 'study_group/1755700904_Desain tanpa judul (7).png', 'study_group/pdf/1755700904_Kelompok Studi Hasil Hutan_compressed.pdf', '2025-08-20 14:41:50'),
(6, 'Silvikultur dan Botani', 'Kelompok studi yang mengkaji silvikultur dan botani serta hubungan struktur dan fungsi tanaman dengan ekologi dan pengelolaan hutan.', 'study_group/1742732285_studi_silvikultur.jpg', 'study_group/pdf/1755692278_KS SILVIKULTUR DAN BOTANI.pdf', '2025-08-20 12:18:02'),
(9, 'Konservasi Ekosistem', 'Kelompok studi yang mencanangkan dan melakukan berbagai macam kegiatan perlindungan dan penjagaan hutan beserta isinya. Selain itu juga, kelompok studi ini melakukan pengamatan dan pemantauan untuk memahami dinamika ekosistem, populasi satwa liar, dan faktor-faktor yang mempengaruhi keberlangsungan hidupnya.', 'study_group/1755662841_Desain tanpa judul (6).png', 'study_group/pdf/1755662842_Materi KS Konservasi Ekosistem_compressed.pdf', '2025-08-20 04:07:24'),
(10, 'Sosial Kehutanan', 'Kelompok studi yang memiliki minat, bakat dan fokus pada studi tentang aspek sosial yang terkait dengan bidang kehutanan. Fokus kegiatannya adalah pengembangan Sumber Daya Manusia dan Partisipasi Masyarakat.', 'study_group/1754989148_Desain tanpa judul (2).png', 'study_group/pdf/1755700935_KS Sosial Kehutanan_compressed (1).pdf', '2025-08-20 14:42:18');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `information`
--
ALTER TABLE `information`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `merchandise`
--
ALTER TABLE `merchandise`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `merchandise_images`
--
ALTER TABLE `merchandise_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `merch_id` (`merch_id`);

--
-- Indeks untuk tabel `merchandise_sizes`
--
ALTER TABLE `merchandise_sizes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `merch_id` (`merch_id`);

--
-- Indeks untuk tabel `program`
--
ALTER TABLE `program`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `structure`
--
ALTER TABLE `structure`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `study_group`
--
ALTER TABLE `study_group`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `information`
--
ALTER TABLE `information`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `merchandise`
--
ALTER TABLE `merchandise`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `merchandise_images`
--
ALTER TABLE `merchandise_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `merchandise_sizes`
--
ALTER TABLE `merchandise_sizes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `program`
--
ALTER TABLE `program`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `structure`
--
ALTER TABLE `structure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT untuk tabel `study_group`
--
ALTER TABLE `study_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `merchandise_images`
--
ALTER TABLE `merchandise_images`
  ADD CONSTRAINT `merchandise_images_ibfk_1` FOREIGN KEY (`merch_id`) REFERENCES `merchandise` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `merchandise_sizes`
--
ALTER TABLE `merchandise_sizes`
  ADD CONSTRAINT `merchandise_sizes_ibfk_1` FOREIGN KEY (`merch_id`) REFERENCES `merchandise` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
