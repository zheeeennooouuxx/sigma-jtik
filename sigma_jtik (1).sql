-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 20, 2026 at 02:31 PM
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
-- Database: `sigma_jtik`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kaprodi') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `token_expired` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama`, `email`, `password`, `role`, `created_at`, `reset_token`, `token_expired`) VALUES
(1, 'Admin Sistem', 'admin@kampus.ac.id', 'admin123', 'admin', '2026-03-15 06:52:42', NULL, NULL),
(2, 'Kepala Jurusan', 'kaprodi@kampus.ac.id', 'kaprodi123', 'kaprodi', '2026-03-15 06:52:42', '44f90e0836e130170e1f30cf4a8583394769dfb45ca9e39fca0450e655b53f80', '2026-04-09 19:10:47'),
(3, 'ikram', 'muhammad.ikram.ino.79@gmail.com', '123', 'admin', '2026-04-09 16:59:01', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id_berita` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `id_kategori_berita` int(11) DEFAULT NULL,
  `tanggal_publish` datetime DEFAULT current_timestamp(),
  `status` enum('aktif','arsip') DEFAULT 'aktif',
  `created_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id_berita`, `judul`, `isi`, `gambar`, `id_kategori_berita`, `tanggal_publish`, `status`, `created_by`, `updated_at`) VALUES
(1, 'Pengumuman Seminar Proposal', 'Seminar proposal mahasiswa akan dilaksanakan mulai tanggal 25 Maret 2026 di ruang seminar jurusan. Diharapkan seluruh peserta mempersiapkan diri dengan baik.', NULL, 1, '2026-03-23 12:44:11', 'arsip', 1, '2026-03-28 18:27:13'),
(2, 'Workshop Penulisan Skripsi', 'Jurusan akan mengadakan workshop penulisan skripsi yang dibimbing langsung oleh dosen pembimbing. Kegiatan ini wajib diikuti oleh mahasiswa tingkat akhir.', NULL, 2, '2026-03-23 12:44:11', 'arsip', 1, '2026-03-28 18:27:13'),
(3, 'Jadwal Ujian Skripsi', 'Ujian skripsi periode Maret 2026 akan dilaksanakan pada tanggal 28-30 Maret 2026. Silakan cek jadwal lengkap pada papan pengumuman.', NULL, 3, '2026-03-23 12:44:11', 'arsip', 1, '2026-03-28 18:27:13'),
(4, 'Info Beasiswa Eksternal', 'Telah dibuka pendaftaran beasiswa dari pemerintah untuk mahasiswa berprestasi. Segera daftarkan diri melalui website resmi.', NULL, 4, '2026-03-23 12:44:11', 'arsip', 1, '2026-03-28 18:27:13'),
(12, 'Mahasiswa JTIK UNM Juara 1 Lomba Web Development Tingkat Nasional', 'Mahasiswa Jurusan Teknik Informatika dan Komputer Universitas Negeri Makassar berhasil meraih Juara 1 dalam ajang National Web Development Competition 2026. Kompetisi ini diikuti oleh lebih dari 200 tim dari berbagai universitas di Indonesia. Tim JTIK UNM berhasil mengungguli peserta lain dengan inovasi sistem e-learning berbasis AI yang dinilai sangat efektif dan inovatif oleh dewan juri.', '1777305908_WhatsApp Image 2026-04-27 at 22.04.25.jpeg', 5, '2026-04-27 00:00:00', 'arsip', 1, '2026-05-04 16:00:30'),
(13, 'Tim Robotika JTIK UNM Raih Medali Emas pada Kompetisi Teknologi Robotika', 'Tim Robotika JTIK UNM kembali mengharumkan nama universitas dengan meraih medali emas pada ajang Indonesia Robotics Competition 2026. Robot yang dikembangkan mampu melakukan navigasi otomatis berbasis sensor dan kecerdasan buatan dengan tingkat akurasi tinggi.', NULL, 5, '2026-04-27 00:00:00', 'arsip', 1, '2026-05-04 16:00:30'),
(14, 'JTIK UNM Masuk 10 Besar Program Studi Terbaik Bidang IT di Indonesia', 'Berdasarkan pemeringkatan nasional tahun 2026, Jurusan Teknik Informatika dan Komputer UNM berhasil masuk dalam 10 besar program studi terbaik bidang teknologi informasi di Indonesia. Capaian ini menjadi bukti peningkatan kualitas akademik dan penelitian di lingkungan jurusan.', NULL, 5, '2026-04-27 00:00:00', 'arsip', 1, '2026-05-04 16:00:30'),
(15, 'Mahasiswa JTIK UNM Lolos Program Internship Google Asia Pacific', 'Beberapa mahasiswa JTIK UNM berhasil lolos seleksi program internship Google Asia Pacific 2026 yang sangat kompetitif. Mereka akan ditempatkan di berbagai divisi teknologi untuk mengembangkan kemampuan di bidang software engineering dan cloud computing.', NULL, 5, '2026-04-27 00:00:00', 'arsip', 1, '2026-05-04 16:00:30');

--
-- Triggers `berita`
--
DELIMITER $$
CREATE TRIGGER `after_delete_berita` AFTER DELETE ON `berita` FOR EACH ROW BEGIN
    INSERT INTO log_aktivitas_admin (id_admin, aktivitas)
    VALUES (OLD.created_by, CONCAT('Menghapus berita: ', OLD.judul));
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `after_insert_berita` AFTER INSERT ON `berita` FOR EACH ROW BEGIN
    INSERT INTO log_aktivitas_admin (id_admin, aktivitas)
    VALUES (NEW.created_by, CONCAT('Menambahkan berita: ', NEW.judul));
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `after_update_berita` AFTER UPDATE ON `berita` FOR EACH ROW BEGIN
    INSERT INTO log_aktivitas_admin (id_admin, aktivitas)
    VALUES (NEW.created_by, CONCAT('Mengedit berita: ', NEW.judul));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `dokumen`
--

CREATE TABLE `dokumen` (
  `id_dokumen` int(11) NOT NULL,
  `nama_dokumen` varchar(150) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `link_drive` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status_link` enum('aktif','nonaktif') DEFAULT 'nonaktif',
  `last_checked` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dokumen`
--

INSERT INTO `dokumen` (`id_dokumen`, `nama_dokumen`, `id_kategori`, `link_drive`, `deskripsi`, `created_by`, `created_at`, `status_link`, `last_checked`) VALUES
(1, 'Lembar Pengesahan Revisi Proposal', 1, 'https://gemini.google.com/app/77834cebde7495a0', 'Digunakan setelah revisi proposal', 1, '2026-03-23 05:02:48', 'aktif', '2026-05-13 07:16:40'),
(2, 'Format Pengajuan Judul', 1, 'https://gemini.google.com/app/77834cebde7495a0', 'Form pengajuan judul skripsi', 1, '2026-03-23 05:02:48', 'aktif', '2026-05-13 07:16:41'),
(3, 'Lembar Konsul', 1, 'https://drive.google.com/xxx3', 'Dokumen konsultasi dengan dosen pembimbing', 1, '2026-03-23 05:02:48', 'nonaktif', '2026-05-13 07:16:41'),
(4, 'Lembar Pengesahan Proposal JTIK', 2, 'https://drive.google.com/xxx4', 'Pengesahan seminar proposal', 1, '2026-03-23 05:02:48', 'nonaktif', '2026-05-13 07:16:42'),
(5, 'VB Seminar Proposal', 2, 'https://drive.google.com/xxx5', 'Virtual background seminar proposal', 1, '2026-03-23 05:02:48', 'nonaktif', '2026-05-13 07:16:42'),
(6, 'Lembar Pengesahan Hasil', 3, 'https://drive.google.com/xxx6', 'Pengesahan hasil penelitian', 1, '2026-03-23 05:02:48', 'nonaktif', '2026-05-13 07:16:43'),
(7, 'Lembar Pengesahan Revisi Hasil', 3, 'https://drive.google.com/drive/folders/1N3Mr0WyxVl-dF9FSPgQpKR9Z_vGC4IRB', 'Revisi seminar hasil', 1, '2026-03-23 05:02:48', 'aktif', '2026-05-13 07:16:44'),
(8, 'Tabulasi Revisi Seminar', 3, 'https://drive.google.com/xxx8', 'Form revisi seminar hasil', 1, '2026-03-23 05:02:48', 'nonaktif', '2026-05-13 07:16:44'),
(9, 'Lembar Pengesahan Skripsi', 4, 'https://drive.google.com/xxx9', 'Pengesahan akhir skripsi', 1, '2026-03-23 05:02:48', 'nonaktif', '2026-05-13 07:16:45'),
(10, 'Virtual Background Ujian Skripsi', 4, 'https://drive.google.com/xxx10', 'Background ujian skripsi', 1, '2026-03-23 05:02:48', 'nonaktif', '2026-05-13 07:16:45'),
(11, 'Lembar Pengesahan Praktik Industri', 5, 'https://drive.google.com/file/d/1Fa98z47yPVwzkPorDXaISbUKKdrlENlF/view', 'Dokumen pengesahan PI', 1, '2026-03-23 05:02:48', 'aktif', '2026-05-13 07:16:46'),
(12, 'Panduan Simpel Skripsi', 6, 'https://drive.google.com/xxx12', 'Panduan pengerjaan skripsi', 1, '2026-03-23 05:02:48', 'nonaktif', '2026-05-13 07:16:46'),
(13, 'Mekanisme Pelaksanaan Ujian', 6, 'https://drive.google.com/xxx13', 'Prosedur ujian skripsi', 1, '2026-03-23 05:02:48', 'nonaktif', '2026-05-13 07:16:47'),
(14, 'Virtual Background Seminar Hasil', 7, 'https://drive.google.com/xxx14', 'Background seminar hasil', 1, '2026-03-23 05:02:48', 'nonaktif', '2026-05-13 07:16:47'),
(15, 'Twibbon Ujian Tutup', 7, 'https://drive.google.com/xxx15', 'Twibbon ujian tutup', 1, '2026-03-23 05:02:48', 'nonaktif', '2026-05-13 07:16:48'),
(16, 'Twibbon Ujian Hasil', 7, 'https://drive.google.com/xxx16', '', 1, '2026-03-23 05:02:48', 'nonaktif', '2026-05-13 07:16:48'),
(17, 'Twibbon Ujian Proposal', 7, 'https://drive.google.com/xxx17', 'Twibbon seminar proposal', 1, '2026-03-23 05:02:48', 'nonaktif', '2026-05-13 07:16:49'),
(23, 'lembar ujian', 1, 'https://drive.google.com/drive/home', 'dxfcghbjlksfhmjty', 1, '2026-04-07 21:41:55', 'aktif', '2026-05-13 07:16:52');

--
-- Triggers `dokumen`
--
DELIMITER $$
CREATE TRIGGER `after_delete_dokumen` AFTER DELETE ON `dokumen` FOR EACH ROW BEGIN
    INSERT INTO log_aktivitas_admin (id_admin, aktivitas)
    VALUES (
        OLD.created_by,
        CONCAT('Menghapus dokumen: ', OLD.nama_dokumen)
    );
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `after_insert_dokumen` AFTER INSERT ON `dokumen` FOR EACH ROW BEGIN
    INSERT INTO log_aktivitas_admin (id_admin, aktivitas)
    VALUES (
        NEW.created_by,
        CONCAT('Menambahkan dokumen: ', NEW.nama_dokumen)
    );
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `after_update_dokumen` AFTER UPDATE ON `dokumen` FOR EACH ROW BEGIN
    INSERT INTO log_aktivitas_admin (id_admin, aktivitas)
    VALUES (
        NEW.created_by,
        CONCAT('Mengedit dokumen: ', NEW.nama_dokumen)
    );
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `kategori_berita`
--

CREATE TABLE `kategori_berita` (
  `id_kategori_berita` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_berita`
--

INSERT INTO `kategori_berita` (`id_kategori_berita`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Akademik', 'Berisi informasi terkait kegiatan akademik seperti jadwal kuliah, seminar, ujian, dan kegiatan pembelajaran lainnya.'),
(2, 'Kegiatan Mahasiswa', 'Berisi informasi mengenai kegiatan mahasiswa seperti workshop, pelatihan, lomba, dan kegiatan organisasi.'),
(3, 'Pengumuman Jurusan', 'Berisi pengumuman resmi dari jurusan seperti jadwal penting, kebijakan akademik, dan informasi administratif.'),
(4, 'Informasi Eksternal', 'Berisi informasi dari luar kampus seperti beasiswa, seminar nasional, dan peluang kegiatan eksternal.'),
(5, 'prestasi jurusan', 'Berisi pengumuman mengenai berbagai prestasi yang diraih oleh jurusan jtik');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_dokumen`
--

CREATE TABLE `kategori_dokumen` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_dokumen`
--

INSERT INTO `kategori_dokumen` (`id_kategori`, `nama_kategori`, `deskripsi`, `created_at`) VALUES
(1, 'Skripsi', 'Dokumen yang berkaitan dengan penyusunan skripsi seperti pengajuan judul, lembar pengesahan, dan lembar konsultasi.', '2026-03-23 04:58:13'),
(2, 'Seminar Proposal', 'Dokumen yang digunakan dalam pelaksanaan seminar proposal seperti lembar pengesahan proposal dan panduan seminar.', '2026-03-23 04:58:13'),
(3, 'Seminar Hasil', 'Dokumen untuk seminar hasil penelitian termasuk lembar pengesahan dan revisi hasil.', '2026-03-23 04:58:13'),
(4, 'Ujian Skripsi', 'Dokumen yang digunakan dalam ujian skripsi seperti lembar pengesahan akhir dan administrasi ujian.', '2026-03-23 04:58:13'),
(5, 'Praktik Industri', 'Dokumen terkait kegiatan praktik industri seperti laporan dan lembar pengesahan.', '2026-03-23 04:58:13'),
(6, 'Panduan Akademik', 'Dokumen panduan umum yang membantu mahasiswa dalam kegiatan akademik.', '2026-03-23 04:58:13'),
(7, 'Media Seminar', 'Media pendukung seperti virtual background dan twibbon untuk kegiatan seminar dan ujian.', '2026-03-23 04:58:13');

-- --------------------------------------------------------

--
-- Table structure for table `laporan_link_error`
--

CREATE TABLE `laporan_link_error` (
  `id_laporan` int(11) NOT NULL,
  `id_link` int(11) NOT NULL,
  `tipe_link` enum('dokumen','sistem') NOT NULL,
  `nama_pelapor` varchar(100) DEFAULT NULL,
  `pesan` text DEFAULT NULL,
  `status` enum('menunggu','diproses','selesai') DEFAULT 'menunggu',
  `tanggal_lapor` timestamp NOT NULL DEFAULT current_timestamp(),
  `tanggal_selesai` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan_link_error`
--

INSERT INTO `laporan_link_error` (`id_laporan`, `id_link`, `tipe_link`, `nama_pelapor`, `pesan`, `status`, `tanggal_lapor`, `tanggal_selesai`) VALUES
(1, 2, 'sistem', 'Andi Saputra', 'Link perpustakaan tidak bisa dibuka', 'selesai', '2026-03-23 05:16:48', '2026-04-13 00:53:46'),
(2, 4, 'sistem', 'Siti Rahma', 'Halaman error 404', 'selesai', '2026-03-23 05:16:48', '2026-05-05 00:17:21'),
(3, 7, 'sistem', 'Budi Santoso', 'Website tidak dapat diakses', 'selesai', '2026-03-23 05:16:48', '2026-04-10 02:55:56'),
(4, 1, 'sistem', 'Mahasiswa Testing', 'Link tidak bisa dibuka', 'selesai', '2026-03-23 05:36:47', '2026-04-13 01:24:25'),
(8, 23, 'dokumen', 'inok', 'eror\r\n', 'selesai', '2026-04-27 17:02:58', '2026-05-05 00:18:55'),
(9, 8, 'sistem', 'inok', 'ororororro', 'selesai', '2026-04-27 17:11:16', '2026-05-05 00:17:21'),
(10, 23, 'dokumen', 'daffa', 'tes', 'selesai', '2026-04-27 19:20:05', '2026-05-05 00:18:55'),
(11, 23, 'dokumen', 'daffa', 'rwaetvhbkmnl', 'selesai', '2026-05-12 15:36:51', '2026-05-12 23:40:03'),
(12, 9, 'sistem', 'daffa', 'wasedcgvhb', 'selesai', '2026-05-12 15:38:53', '2026-05-12 23:40:03'),
(13, 8, 'sistem', 'Mahasiswa Test', 'Test', 'selesai', '2026-05-12 23:05:09', '2026-05-13 07:16:52'),
(14, 3, 'sistem', 'daffa', 'tidak  buisa diakses', 'menunggu', '2026-05-13 06:37:25', NULL);

--
-- Triggers `laporan_link_error`
--
DELIMITER $$
CREATE TRIGGER `after_insert_laporan` AFTER INSERT ON `laporan_link_error` FOR EACH ROW BEGIN
    INSERT INTO log_aktivitas_admin (id_admin, aktivitas)
    VALUES (
        1,
        CONCAT(
            'Laporan baru: ',
            NEW.nama_pelapor,
            ' melaporkan link ID ',
            NEW.id_link
        )
    );
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `after_update_laporan` AFTER UPDATE ON `laporan_link_error` FOR EACH ROW BEGIN
    IF OLD.status <> NEW.status THEN
        INSERT INTO log_aktivitas_admin (id_admin, aktivitas)
        VALUES (
            1,
            CONCAT(
                'Laporan ID ', NEW.id_laporan,
                ' berubah dari ',
                OLD.status,
                ' ke ',
                NEW.status
            )
        );
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `link_sistem`
--

CREATE TABLE `link_sistem` (
  `id_link` int(11) NOT NULL,
  `nama_sistem` varchar(200) NOT NULL,
  `url` varchar(500) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('aktif','dibatasi','rusak','timeout','server_error','nonaktif') DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_checked` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `link_sistem`
--

INSERT INTO `link_sistem` (`id_link`, `nama_sistem`, `url`, `deskripsi`, `status`, `created_by`, `created_at`, `last_checked`) VALUES
(1, 'Sistem Informasi KKN', 'https://youtube.com/', 'Sistem untuk pengelolaan Kuliah Kerja Nyata', 'aktif', 1, '2026-03-23 05:16:01', '2026-05-12 23:16:33'),
(2, 'Perpustakaan Digital', 'https://www.youtube.com/', 'Akses buku dan referensi digital mahasiswa', 'aktif', 1, '2026-03-23 05:16:01', '2026-05-12 23:16:33'),
(3, 'Jurnal Mediatik PTIK', 'https://jurnal.ptik.ac.id', 'Publikasi jurnal ilmiah mahasiswa dan dosen', 'timeout', 1, '2026-03-23 05:16:01', '2026-05-12 23:16:33'),
(4, 'Sistem Pengajuan Judul', 'https://drive.google.com/drive/home', 'Pengajuan judul skripsi secara online', 'aktif', 1, '2026-03-23 05:16:01', '2026-05-12 23:16:35'),
(5, 'Aplikasi Artikel Mahasiswa', 'https://artikel.kampus.ac.id', 'Pengelolaan artikel ilmiah mahasiswa', 'timeout', 1, '2026-03-23 05:16:01', '2026-05-12 23:16:35'),
(6, 'Aplikasi Praktik Industri', 'https://drive.google.com/drive/folders/1JhWsJfzvuCE2S1tH0JOzE7sdRS7ejqNH', 'Sistem pengelolaan praktik industri', 'aktif', 1, '2026-03-23 05:16:01', '2026-05-12 23:16:36'),
(7, 'Informasi Seminar Mahasiswa', 'https://www.youtube.com', 'Informasi seminar mahasiswa tahun berjalan', 'aktif', 1, '2026-03-23 05:16:01', '2026-05-12 23:16:37'),
(8, 'SISTEM INFORMASI PRODI TEKNIK KOMPUTER', 'https://tekom-ft.unm.ac.id/', 'SISTEM INFORMASI PRODI TEKNIK KOMPUTER', 'aktif', 1, '2026-03-23 05:31:47', '2026-05-12 23:16:38'),
(9, 'INFORMASI KKN', 'https://kkn.unm.ac.id/', 'Sistem Informasi seputar KKN', 'aktif', 1, '2026-03-23 05:33:21', '2026-05-12 23:16:39');

--
-- Triggers `link_sistem`
--
DELIMITER $$
CREATE TRIGGER `after_insert_link` AFTER INSERT ON `link_sistem` FOR EACH ROW BEGIN
    INSERT INTO log_aktivitas_admin (id_admin, aktivitas)
    VALUES (
        NEW.created_by,
        CONCAT('Menambahkan link sistem: ', NEW.nama_sistem)
    );
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `after_update_link` AFTER UPDATE ON `link_sistem` FOR EACH ROW BEGIN
    INSERT INTO log_aktivitas_admin (id_admin, aktivitas)
    VALUES (
        NEW.created_by,
        CONCAT('Mengupdate link sistem: ', NEW.nama_sistem, ' (status: ', NEW.status, ')')
    );
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas_admin`
--

CREATE TABLE `log_aktivitas_admin` (
  `id_log` int(11) NOT NULL,
  `id_admin` int(11) DEFAULT NULL,
  `aktivitas` varchar(255) DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_aktivitas_admin`
--

INSERT INTO `log_aktivitas_admin` (`id_log`, `id_admin`, `aktivitas`, `waktu`) VALUES
(1, 1, 'Mengupdate link sistem: Sistem Informasi KKN (status: aktif)', '2026-04-26 20:06:19'),
(2, 1, 'Mengupdate link sistem: Perpustakaan Digital (status: aktif)', '2026-04-26 20:06:19'),
(3, 1, 'Mengupdate link sistem: Jurnal Mediatik PTIK (status: timeout)', '2026-04-26 20:06:19'),
(4, 1, 'Mengupdate link sistem: Sistem Pengajuan Judul (status: aktif)', '2026-04-26 20:06:21'),
(5, 1, 'Mengupdate link sistem: Aplikasi Artikel Mahasiswa (status: timeout)', '2026-04-26 20:06:21'),
(6, 1, 'Mengupdate link sistem: Aplikasi Praktik Industri (status: timeout)', '2026-04-26 20:06:21'),
(7, 1, 'Mengupdate link sistem: Informasi Seminar Mahasiswa (status: aktif)', '2026-04-26 20:06:22'),
(8, 1, 'Mengupdate link sistem: TEST LINK a (status: aktif)', '2026-04-26 20:06:23'),
(9, 1, 'Mengupdate link sistem: TEST LINK BARU (status: aktif)', '2026-04-26 20:06:24'),
(10, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Proposal', '2026-04-26 20:06:25'),
(11, 1, 'Mengedit dokumen: Format Pengajuan Judul', '2026-04-26 20:06:26'),
(12, 1, 'Mengedit dokumen: Lembar Konsul', '2026-04-26 20:06:26'),
(13, 1, 'Mengedit dokumen: Lembar Pengesahan Proposal JTIK', '2026-04-26 20:06:27'),
(14, 1, 'Mengedit dokumen: VB Seminar Proposal', '2026-04-26 20:06:27'),
(15, 1, 'Mengedit dokumen: Lembar Pengesahan Hasil', '2026-04-26 20:06:28'),
(16, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Hasil', '2026-04-26 20:06:29'),
(17, 1, 'Mengedit dokumen: Tabulasi Revisi Seminar', '2026-04-26 20:06:29'),
(18, 1, 'Mengedit dokumen: Lembar Pengesahan Skripsi', '2026-04-26 20:06:30'),
(19, 1, 'Mengedit dokumen: Virtual Background Ujian Skripsi', '2026-04-26 20:06:30'),
(20, 1, 'Mengedit dokumen: Lembar Pengesahan Praktik Industri', '2026-04-26 20:06:31'),
(21, 1, 'Mengedit dokumen: Panduan Simpel Skripsi', '2026-04-26 20:06:31'),
(22, 1, 'Mengedit dokumen: Mekanisme Pelaksanaan Ujian', '2026-04-26 20:06:32'),
(23, 1, 'Mengedit dokumen: Virtual Background Seminar Hasil', '2026-04-26 20:06:32'),
(24, 1, 'Mengedit dokumen: Twibbon Ujian Tutup', '2026-04-26 20:06:33'),
(25, 1, 'Mengedit dokumen: Twibbon Ujian Hasil', '2026-04-26 20:06:33'),
(26, 1, 'Mengedit dokumen: Twibbon Ujian Proposal', '2026-04-26 20:06:34'),
(27, 1, 'Mengedit dokumen: qw', '2026-04-26 20:06:35'),
(28, 1, 'Mengedit dokumen: lembar ujian', '2026-04-26 20:06:35'),
(29, 1, 'Menambahkan berita: Mahasiswa JTIK UNM Juara 1 Lomba Web Development Tingkat Nasional', '2026-04-26 21:27:02'),
(30, 1, 'Menambahkan berita: Tim Robotika JTIK UNM Raih Medali Emas pada Kompetisi Teknologi Robotika', '2026-04-26 21:27:02'),
(31, 1, 'Menambahkan berita: JTIK UNM Masuk 10 Besar Program Studi Terbaik Bidang IT di Indonesia', '2026-04-26 21:27:02'),
(32, 1, 'Menambahkan berita: Mahasiswa JTIK UNM Lolos Program Internship Google Asia Pacific', '2026-04-26 21:27:02'),
(33, 1, 'Mengedit berita: Mahasiswa JTIK UNM Juara 1 Lomba Web Development Tingkat Nasional', '2026-04-26 21:27:31'),
(34, 1, 'Mengedit berita: Tim Robotika JTIK UNM Raih Medali Emas pada Kompetisi Teknologi Robotika', '2026-04-26 21:27:31'),
(35, 1, 'Mengedit berita: JTIK UNM Masuk 10 Besar Program Studi Terbaik Bidang IT di Indonesia', '2026-04-26 21:27:31'),
(36, 1, 'Mengedit berita: Mahasiswa JTIK UNM Lolos Program Internship Google Asia Pacific', '2026-04-26 21:27:31'),
(37, 1, 'Mengedit berita: Mahasiswa JTIK UNM Juara 1 Lomba Web Development Tingkat Nasional', '2026-04-26 22:33:42'),
(38, 1, 'Mengedit berita: Tim Robotika JTIK UNM Raih Medali Emas pada Kompetisi Teknologi Robotika', '2026-04-26 22:33:42'),
(39, 1, 'Mengedit berita: JTIK UNM Masuk 10 Besar Program Studi Terbaik Bidang IT di Indonesia', '2026-04-26 22:33:42'),
(40, 1, 'Mengedit berita: Mahasiswa JTIK UNM Lolos Program Internship Google Asia Pacific', '2026-04-26 22:33:42'),
(41, 1, 'Mengedit berita: Mahasiswa JTIK UNM Lolos Program Internship Google Asia Pacific', '2026-04-26 22:37:38'),
(42, 1, 'Mengedit berita: Mahasiswa JTIK UNM Lolos Program Internship Google Asia Pacific', '2026-04-26 22:37:38'),
(43, 1, 'Mengedit berita: Mahasiswa JTIK UNM Lolos Program Internship Google Asia Pacific', '2026-04-26 22:37:45'),
(44, 1, 'Mengedit berita: Mahasiswa JTIK UNM Lolos Program Internship Google Asia Pacific', '2026-04-26 22:37:45'),
(45, 1, 'Mengedit berita: JTIK UNM Masuk 10 Besar Program Studi Terbaik Bidang IT di Indonesia', '2026-04-26 22:37:58'),
(46, 1, 'Mengedit berita: TEST TRIGGER BERITA', '2026-04-26 22:38:16'),
(47, 1, 'Mengedit berita: TEST TRIGGER BERITA', '2026-04-26 22:38:16'),
(48, 1, 'Mengedit berita: Mahasiswa JTIK UNM Lolos Program Internship Google Asia Pacific', '2026-04-26 22:38:45'),
(49, 1, 'Mengedit berita: Mahasiswa JTIK UNM Juara 1 Lomba Web Development Tingkat Nasional', '2026-04-26 22:39:03'),
(50, 1, 'Mengedit berita: Tim Robotika JTIK UNM Raih Medali Emas pada Kompetisi Teknologi Robotika', '2026-04-26 22:39:16'),
(51, 1, 'Mengedit berita: Tim Robotika JTIK UNM Raih Medali Emas pada Kompetisi Teknologi Robotika', '2026-04-26 22:39:27'),
(52, 1, 'Mengedit berita: JTIK UNM Masuk 10 Besar Program Studi Terbaik Bidang IT di Indonesia', '2026-04-26 22:39:43'),
(53, 1, 'Mengedit berita: Mahasiswa JTIK UNM Juara 1 Lomba Web Development Tingkat Nasional', '2026-04-27 16:05:08'),
(54, 1, NULL, '2026-04-27 16:29:34'),
(55, 1, 'Laporan baru: inok melaporkan link ID 23', '2026-04-27 17:02:58'),
(56, 1, 'Laporan baru: inok melaporkan link ID 8', '2026-04-27 17:11:16'),
(57, 1, 'Mengupdate link sistem: Aplikasi Praktik Industri (status: aktif)', '2026-04-27 17:25:11'),
(58, 1, 'Laporan baru: daffa melaporkan link ID 23', '2026-04-27 19:20:05'),
(59, 1, 'Mengedit berita: Mahasiswa JTIK UNM Juara 1 Lomba Web Development Tingkat Nasional', '2026-05-04 16:00:30'),
(60, 1, 'Mengedit berita: Tim Robotika JTIK UNM Raih Medali Emas pada Kompetisi Teknologi Robotika', '2026-05-04 16:00:30'),
(61, 1, 'Mengedit berita: JTIK UNM Masuk 10 Besar Program Studi Terbaik Bidang IT di Indonesia', '2026-05-04 16:00:30'),
(62, 1, 'Mengedit berita: Mahasiswa JTIK UNM Lolos Program Internship Google Asia Pacific', '2026-05-04 16:00:30'),
(63, 1, 'Mengupdate link sistem: Sistem Informasi KKN (status: aktif)', '2026-05-04 16:17:03'),
(64, 1, 'Mengupdate link sistem: Perpustakaan Digital (status: aktif)', '2026-05-04 16:17:04'),
(65, 1, 'Mengupdate link sistem: Jurnal Mediatik PTIK (status: timeout)', '2026-05-04 16:17:04'),
(66, 1, 'Mengupdate link sistem: Sistem Pengajuan Judul (status: aktif)', '2026-05-04 16:17:05'),
(67, 1, 'Mengupdate link sistem: Aplikasi Artikel Mahasiswa (status: timeout)', '2026-05-04 16:17:05'),
(68, 1, 'Mengupdate link sistem: Aplikasi Praktik Industri (status: aktif)', '2026-05-04 16:17:07'),
(69, 1, 'Mengupdate link sistem: Informasi Seminar Mahasiswa (status: aktif)', '2026-05-04 16:17:07'),
(70, 1, 'Mengupdate link sistem: TEST LINK a (status: aktif)', '2026-05-04 16:17:09'),
(71, 1, 'Mengupdate link sistem: TEST LINK BARU (status: aktif)', '2026-05-04 16:17:10'),
(72, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Proposal', '2026-05-04 16:17:11'),
(73, 1, 'Mengedit dokumen: Format Pengajuan Judul', '2026-05-04 16:17:12'),
(74, 1, 'Mengedit dokumen: Lembar Konsul', '2026-05-04 16:17:12'),
(75, 1, 'Mengedit dokumen: Lembar Pengesahan Proposal JTIK', '2026-05-04 16:17:12'),
(76, 1, 'Mengedit dokumen: VB Seminar Proposal', '2026-05-04 16:17:13'),
(77, 1, 'Mengedit dokumen: Lembar Pengesahan Hasil', '2026-05-04 16:17:13'),
(78, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Hasil', '2026-05-04 16:17:14'),
(79, 1, 'Mengedit dokumen: Tabulasi Revisi Seminar', '2026-05-04 16:17:15'),
(80, 1, 'Mengedit dokumen: Lembar Pengesahan Skripsi', '2026-05-04 16:17:16'),
(81, 1, 'Mengedit dokumen: Virtual Background Ujian Skripsi', '2026-05-04 16:17:16'),
(82, 1, 'Mengedit dokumen: Lembar Pengesahan Praktik Industri', '2026-05-04 16:17:16'),
(83, 1, 'Mengedit dokumen: Panduan Simpel Skripsi', '2026-05-04 16:17:17'),
(84, 1, 'Mengedit dokumen: Mekanisme Pelaksanaan Ujian', '2026-05-04 16:17:17'),
(85, 1, 'Mengedit dokumen: Virtual Background Seminar Hasil', '2026-05-04 16:17:18'),
(86, 1, 'Mengedit dokumen: Twibbon Ujian Tutup', '2026-05-04 16:17:18'),
(87, 1, 'Mengedit dokumen: Twibbon Ujian Hasil', '2026-05-04 16:17:19'),
(88, 1, 'Mengedit dokumen: Twibbon Ujian Proposal', '2026-05-04 16:17:19'),
(89, 1, 'Mengedit dokumen: qw', '2026-05-04 16:17:21'),
(90, 1, 'Mengedit dokumen: lembar ujian', '2026-05-04 16:17:21'),
(91, 1, 'Laporan ID 2 berubah dari menunggu ke selesai', '2026-05-04 16:17:21'),
(92, 1, 'Laporan ID 9 berubah dari menunggu ke selesai', '2026-05-04 16:17:21'),
(93, 1, 'Laporan ID 8 berubah dari menunggu ke diproses', '2026-05-04 16:18:04'),
(94, 1, 'Mengedit dokumen: lembar ujian', '2026-05-04 16:18:26'),
(95, 1, 'Mengupdate link sistem: Sistem Informasi KKN (status: aktif)', '2026-05-04 16:18:35'),
(96, 1, 'Mengupdate link sistem: Perpustakaan Digital (status: aktif)', '2026-05-04 16:18:36'),
(97, 1, 'Mengupdate link sistem: Jurnal Mediatik PTIK (status: timeout)', '2026-05-04 16:18:36'),
(98, 1, 'Mengupdate link sistem: Sistem Pengajuan Judul (status: aktif)', '2026-05-04 16:18:37'),
(99, 1, 'Mengupdate link sistem: Aplikasi Artikel Mahasiswa (status: timeout)', '2026-05-04 16:18:37'),
(100, 1, 'Mengupdate link sistem: Aplikasi Praktik Industri (status: aktif)', '2026-05-04 16:18:38'),
(101, 1, 'Mengupdate link sistem: Informasi Seminar Mahasiswa (status: aktif)', '2026-05-04 16:18:39'),
(102, 1, 'Mengupdate link sistem: TEST LINK a (status: aktif)', '2026-05-04 16:18:40'),
(103, 1, 'Mengupdate link sistem: TEST LINK BARU (status: aktif)', '2026-05-04 16:18:42'),
(104, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Proposal', '2026-05-04 16:18:42'),
(105, 1, 'Mengedit dokumen: Format Pengajuan Judul', '2026-05-04 16:18:43'),
(106, 1, 'Mengedit dokumen: Lembar Konsul', '2026-05-04 16:18:44'),
(107, 1, 'Mengedit dokumen: Lembar Pengesahan Proposal JTIK', '2026-05-04 16:18:44'),
(108, 1, 'Mengedit dokumen: VB Seminar Proposal', '2026-05-04 16:18:45'),
(109, 1, 'Mengedit dokumen: Lembar Pengesahan Hasil', '2026-05-04 16:18:45'),
(110, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Hasil', '2026-05-04 16:18:47'),
(111, 1, 'Mengedit dokumen: Tabulasi Revisi Seminar', '2026-05-04 16:18:47'),
(112, 1, 'Mengedit dokumen: Lembar Pengesahan Skripsi', '2026-05-04 16:18:47'),
(113, 1, 'Mengedit dokumen: Virtual Background Ujian Skripsi', '2026-05-04 16:18:48'),
(114, 1, 'Mengedit dokumen: Lembar Pengesahan Praktik Industri', '2026-05-04 16:18:49'),
(115, 1, 'Mengedit dokumen: Panduan Simpel Skripsi', '2026-05-04 16:18:49'),
(116, 1, 'Mengedit dokumen: Mekanisme Pelaksanaan Ujian', '2026-05-04 16:18:50'),
(117, 1, 'Mengedit dokumen: Virtual Background Seminar Hasil', '2026-05-04 16:18:50'),
(118, 1, 'Mengedit dokumen: Twibbon Ujian Tutup', '2026-05-04 16:18:51'),
(119, 1, 'Mengedit dokumen: Twibbon Ujian Hasil', '2026-05-04 16:18:51'),
(120, 1, 'Mengedit dokumen: Twibbon Ujian Proposal', '2026-05-04 16:18:52'),
(121, 1, 'Mengedit dokumen: qw', '2026-05-04 16:18:53'),
(122, 1, 'Mengedit dokumen: lembar ujian', '2026-05-04 16:18:55'),
(123, 1, 'Laporan ID 8 berubah dari diproses ke selesai', '2026-05-04 16:18:55'),
(124, 1, 'Laporan ID 10 berubah dari menunggu ke selesai', '2026-05-04 16:18:55'),
(125, 1, 'Mengupdate link sistem: INFORMASI KKN (status: aktif)', '2026-05-04 16:31:07'),
(126, 1, 'Mengupdate link sistem: SISTEM INFORMASI PRODI TEKNIK KOMPUTER (status: aktif)', '2026-05-04 16:33:27'),
(127, 1, 'Mengedit dokumen: Lembar Pengesahan Praktik Industri', '2026-05-04 16:35:46'),
(128, 1, 'Mengedit dokumen: Lembar Pengesahan Praktik Industri', '2026-05-04 16:36:02'),
(129, 1, 'Mengupdate link sistem: Sistem Informasi KKN (status: timeout)', '2026-05-04 16:36:23'),
(130, 1, 'Mengupdate link sistem: Perpustakaan Digital (status: aktif)', '2026-05-04 16:36:24'),
(131, 1, 'Mengupdate link sistem: Jurnal Mediatik PTIK (status: timeout)', '2026-05-04 16:36:24'),
(132, 1, 'Mengupdate link sistem: Sistem Pengajuan Judul (status: aktif)', '2026-05-04 16:36:25'),
(133, 1, 'Mengupdate link sistem: Aplikasi Artikel Mahasiswa (status: timeout)', '2026-05-04 16:36:25'),
(134, 1, 'Mengupdate link sistem: Aplikasi Praktik Industri (status: aktif)', '2026-05-04 16:36:27'),
(135, 1, 'Mengupdate link sistem: Informasi Seminar Mahasiswa (status: aktif)', '2026-05-04 16:36:28'),
(136, 1, 'Mengupdate link sistem: SISTEM INFORMASI PRODI TEKNIK KOMPUTER (status: timeout)', '2026-05-04 16:36:30'),
(137, 1, 'Mengupdate link sistem: INFORMASI KKN (status: aktif)', '2026-05-04 16:36:31'),
(138, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Proposal', '2026-05-04 16:36:31'),
(139, 1, 'Mengedit dokumen: Format Pengajuan Judul', '2026-05-04 16:36:32'),
(140, 1, 'Mengedit dokumen: Lembar Konsul', '2026-05-04 16:36:33'),
(141, 1, 'Mengedit dokumen: Lembar Pengesahan Proposal JTIK', '2026-05-04 16:36:33'),
(142, 1, 'Mengedit dokumen: VB Seminar Proposal', '2026-05-04 16:36:34'),
(143, 1, 'Mengedit dokumen: Lembar Pengesahan Hasil', '2026-05-04 16:36:34'),
(144, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Hasil', '2026-05-04 16:36:36'),
(145, 1, 'Mengedit dokumen: Tabulasi Revisi Seminar', '2026-05-04 16:36:36'),
(146, 1, 'Mengedit dokumen: Lembar Pengesahan Skripsi', '2026-05-04 16:36:37'),
(147, 1, 'Mengedit dokumen: Virtual Background Ujian Skripsi', '2026-05-04 16:36:37'),
(148, 1, 'Mengedit dokumen: Lembar Pengesahan Praktik Industri', '2026-05-04 16:36:38'),
(149, 1, 'Mengedit dokumen: Panduan Simpel Skripsi', '2026-05-04 16:36:39'),
(150, 1, 'Mengedit dokumen: Mekanisme Pelaksanaan Ujian', '2026-05-04 16:36:39'),
(151, 1, 'Mengedit dokumen: Virtual Background Seminar Hasil', '2026-05-04 16:36:40'),
(152, 1, 'Mengedit dokumen: Twibbon Ujian Tutup', '2026-05-04 16:36:40'),
(153, 1, 'Mengedit dokumen: Twibbon Ujian Hasil', '2026-05-04 16:36:41'),
(154, 1, 'Mengedit dokumen: Twibbon Ujian Proposal', '2026-05-04 16:36:41'),
(155, 1, 'Mengedit dokumen: qw', '2026-05-04 16:36:43'),
(156, 1, 'Mengedit dokumen: lembar ujian', '2026-05-04 16:36:44'),
(157, 1, 'Menghapus dokumen: qw', '2026-05-04 17:19:01'),
(158, 1, 'Menghapus berita: TEST TRIGGER BERITA', '2026-05-04 17:19:13'),
(159, 1, 'Laporan baru: daffa melaporkan link ID 23', '2026-05-12 15:36:51'),
(160, 1, 'Laporan ID 11 berubah dari menunggu ke diproses', '2026-05-12 15:38:21'),
(161, 1, 'Laporan baru: daffa melaporkan link ID 9', '2026-05-12 15:38:53'),
(162, 1, 'Laporan ID 12 berubah dari menunggu ke diproses', '2026-05-12 15:39:01'),
(163, 1, 'Mengupdate link sistem: Sistem Informasi KKN (status: timeout)', '2026-05-12 15:39:31'),
(164, 1, 'Mengupdate link sistem: Perpustakaan Digital (status: aktif)', '2026-05-12 15:39:32'),
(165, 1, 'Mengupdate link sistem: Jurnal Mediatik PTIK (status: timeout)', '2026-05-12 15:39:33'),
(166, 1, 'Mengupdate link sistem: Sistem Pengajuan Judul (status: aktif)', '2026-05-12 15:39:35'),
(167, 1, 'Mengupdate link sistem: Aplikasi Artikel Mahasiswa (status: timeout)', '2026-05-12 15:39:35'),
(168, 1, 'Mengupdate link sistem: Aplikasi Praktik Industri (status: aktif)', '2026-05-12 15:39:36'),
(169, 1, 'Mengupdate link sistem: Informasi Seminar Mahasiswa (status: aktif)', '2026-05-12 15:39:38'),
(170, 1, 'Mengupdate link sistem: SISTEM INFORMASI PRODI TEKNIK KOMPUTER (status: timeout)', '2026-05-12 15:39:41'),
(171, 1, 'Mengupdate link sistem: INFORMASI KKN (status: aktif)', '2026-05-12 15:39:42'),
(172, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Proposal', '2026-05-12 15:39:43'),
(173, 1, 'Mengedit dokumen: Format Pengajuan Judul', '2026-05-12 15:39:53'),
(174, 1, 'Mengedit dokumen: Lembar Konsul', '2026-05-12 15:39:53'),
(175, 1, 'Mengedit dokumen: Lembar Pengesahan Proposal JTIK', '2026-05-12 15:39:54'),
(176, 1, 'Mengedit dokumen: VB Seminar Proposal', '2026-05-12 15:39:54'),
(177, 1, 'Mengedit dokumen: Lembar Pengesahan Hasil', '2026-05-12 15:39:55'),
(178, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Hasil', '2026-05-12 15:39:56'),
(179, 1, 'Mengedit dokumen: Tabulasi Revisi Seminar', '2026-05-12 15:39:57'),
(180, 1, 'Mengedit dokumen: Lembar Pengesahan Skripsi', '2026-05-12 15:39:57'),
(181, 1, 'Mengedit dokumen: Virtual Background Ujian Skripsi', '2026-05-12 15:39:58'),
(182, 1, 'Mengedit dokumen: Lembar Pengesahan Praktik Industri', '2026-05-12 15:39:58'),
(183, 1, 'Mengedit dokumen: Panduan Simpel Skripsi', '2026-05-12 15:39:59'),
(184, 1, 'Mengedit dokumen: Mekanisme Pelaksanaan Ujian', '2026-05-12 15:39:59'),
(185, 1, 'Mengedit dokumen: Virtual Background Seminar Hasil', '2026-05-12 15:40:00'),
(186, 1, 'Mengedit dokumen: Twibbon Ujian Tutup', '2026-05-12 15:40:01'),
(187, 1, 'Mengedit dokumen: Twibbon Ujian Hasil', '2026-05-12 15:40:01'),
(188, 1, 'Mengedit dokumen: Twibbon Ujian Proposal', '2026-05-12 15:40:02'),
(189, 1, 'Mengedit dokumen: lembar ujian', '2026-05-12 15:40:03'),
(190, 1, 'Laporan ID 12 berubah dari diproses ke selesai', '2026-05-12 15:40:03'),
(191, 1, 'Laporan ID 11 berubah dari diproses ke selesai', '2026-05-12 15:40:03'),
(192, 1, 'Mengupdate link sistem: Sistem Informasi KKN (status: timeout)', '2026-05-12 15:40:31'),
(193, 1, 'Mengupdate link sistem: Perpustakaan Digital (status: aktif)', '2026-05-12 15:40:32'),
(194, 1, 'Mengupdate link sistem: Jurnal Mediatik PTIK (status: timeout)', '2026-05-12 15:40:32'),
(195, 1, 'Mengupdate link sistem: Sistem Pengajuan Judul (status: aktif)', '2026-05-12 15:40:33'),
(196, 1, 'Mengupdate link sistem: Aplikasi Artikel Mahasiswa (status: timeout)', '2026-05-12 15:40:33'),
(197, 1, 'Mengupdate link sistem: Aplikasi Praktik Industri (status: aktif)', '2026-05-12 15:40:35'),
(198, 1, 'Mengupdate link sistem: Informasi Seminar Mahasiswa (status: aktif)', '2026-05-12 15:40:36'),
(199, 1, 'Mengupdate link sistem: SISTEM INFORMASI PRODI TEKNIK KOMPUTER (status: timeout)', '2026-05-12 15:40:38'),
(200, 1, 'Mengupdate link sistem: INFORMASI KKN (status: aktif)', '2026-05-12 15:40:39'),
(201, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Proposal', '2026-05-12 15:40:40'),
(202, 1, 'Mengedit dokumen: Format Pengajuan Judul', '2026-05-12 15:40:41'),
(203, 1, 'Mengedit dokumen: Lembar Konsul', '2026-05-12 15:40:41'),
(204, 1, 'Mengedit dokumen: Lembar Pengesahan Proposal JTIK', '2026-05-12 15:40:42'),
(205, 1, 'Mengedit dokumen: VB Seminar Proposal', '2026-05-12 15:40:43'),
(206, 1, 'Mengedit dokumen: Lembar Pengesahan Hasil', '2026-05-12 15:40:43'),
(207, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Hasil', '2026-05-12 15:40:44'),
(208, 1, 'Mengedit dokumen: Tabulasi Revisi Seminar', '2026-05-12 15:40:45'),
(209, 1, 'Mengedit dokumen: Lembar Pengesahan Skripsi', '2026-05-12 15:40:45'),
(210, 1, 'Mengedit dokumen: Virtual Background Ujian Skripsi', '2026-05-12 15:40:46'),
(211, 1, 'Mengedit dokumen: Lembar Pengesahan Praktik Industri', '2026-05-12 15:40:47'),
(212, 1, 'Mengedit dokumen: Panduan Simpel Skripsi', '2026-05-12 15:40:48'),
(213, 1, 'Mengedit dokumen: Mekanisme Pelaksanaan Ujian', '2026-05-12 15:40:48'),
(214, 1, 'Mengedit dokumen: Virtual Background Seminar Hasil', '2026-05-12 15:40:49'),
(215, 1, 'Mengedit dokumen: Twibbon Ujian Tutup', '2026-05-12 15:40:49'),
(216, 1, 'Mengedit dokumen: Twibbon Ujian Hasil', '2026-05-12 15:40:50'),
(217, 1, 'Mengedit dokumen: Twibbon Ujian Proposal', '2026-05-12 15:40:50'),
(218, 1, 'Mengedit dokumen: lembar ujian', '2026-05-12 15:40:52'),
(219, 1, 'Mengupdate link sistem: Sistem Informasi KKN (status: timeout)', '2026-05-12 15:41:33'),
(220, 1, 'Mengupdate link sistem: Perpustakaan Digital (status: aktif)', '2026-05-12 15:41:34'),
(221, 1, 'Mengupdate link sistem: Jurnal Mediatik PTIK (status: timeout)', '2026-05-12 15:41:34'),
(222, 1, 'Mengupdate link sistem: Sistem Pengajuan Judul (status: aktif)', '2026-05-12 15:41:36'),
(223, 1, 'Mengupdate link sistem: Aplikasi Artikel Mahasiswa (status: timeout)', '2026-05-12 15:41:36'),
(224, 1, 'Mengupdate link sistem: Aplikasi Praktik Industri (status: aktif)', '2026-05-12 15:41:37'),
(225, 1, 'Mengupdate link sistem: Informasi Seminar Mahasiswa (status: aktif)', '2026-05-12 15:41:38'),
(226, 1, 'Mengupdate link sistem: SISTEM INFORMASI PRODI TEKNIK KOMPUTER (status: timeout)', '2026-05-12 15:41:40'),
(227, 1, 'Mengupdate link sistem: INFORMASI KKN (status: aktif)', '2026-05-12 15:41:41'),
(228, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Proposal', '2026-05-12 15:41:42'),
(229, 1, 'Mengedit dokumen: Format Pengajuan Judul', '2026-05-12 15:41:52'),
(230, 1, 'Mengedit dokumen: Lembar Konsul', '2026-05-12 15:41:53'),
(231, 1, 'Mengedit dokumen: Lembar Pengesahan Proposal JTIK', '2026-05-12 15:41:53'),
(232, 1, 'Mengedit dokumen: VB Seminar Proposal', '2026-05-12 15:41:54'),
(233, 1, 'Mengedit dokumen: Lembar Pengesahan Hasil', '2026-05-12 15:41:54'),
(234, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Hasil', '2026-05-12 15:41:55'),
(235, 1, 'Mengedit dokumen: Tabulasi Revisi Seminar', '2026-05-12 15:41:56'),
(236, 1, 'Mengedit dokumen: Lembar Pengesahan Skripsi', '2026-05-12 15:41:56'),
(237, 1, 'Mengedit dokumen: Virtual Background Ujian Skripsi', '2026-05-12 15:41:57'),
(238, 1, 'Mengedit dokumen: Lembar Pengesahan Praktik Industri', '2026-05-12 15:41:58'),
(239, 1, 'Mengedit dokumen: Panduan Simpel Skripsi', '2026-05-12 15:41:58'),
(240, 1, 'Mengedit dokumen: Mekanisme Pelaksanaan Ujian', '2026-05-12 15:41:59'),
(241, 1, 'Mengedit dokumen: Virtual Background Seminar Hasil', '2026-05-12 15:41:59'),
(242, 1, 'Mengedit dokumen: Twibbon Ujian Tutup', '2026-05-12 15:42:00'),
(243, 1, 'Mengedit dokumen: Twibbon Ujian Hasil', '2026-05-12 15:42:01'),
(244, 1, 'Mengedit dokumen: Twibbon Ujian Proposal', '2026-05-12 15:42:01'),
(245, 1, 'Mengedit dokumen: lembar ujian', '2026-05-12 15:42:03'),
(246, 1, 'Laporan baru: Mahasiswa Test melaporkan link ID 8', '2026-05-12 23:05:09'),
(247, 1, 'Laporan ID 13 berubah dari menunggu ke diproses', '2026-05-12 23:11:26'),
(248, 1, 'Mengupdate link sistem: SISTEM INFORMASI PRODI TEKNIK KOMPUTER (status: aktif)', '2026-05-12 23:15:48'),
(249, 1, 'Mengupdate link sistem: Sistem Informasi KKN (status: aktif)', '2026-05-12 23:16:33'),
(250, 1, 'Mengupdate link sistem: Perpustakaan Digital (status: aktif)', '2026-05-12 23:16:33'),
(251, 1, 'Mengupdate link sistem: Jurnal Mediatik PTIK (status: timeout)', '2026-05-12 23:16:33'),
(252, 1, 'Mengupdate link sistem: Sistem Pengajuan Judul (status: aktif)', '2026-05-12 23:16:35'),
(253, 1, 'Mengupdate link sistem: Aplikasi Artikel Mahasiswa (status: timeout)', '2026-05-12 23:16:35'),
(254, 1, 'Mengupdate link sistem: Aplikasi Praktik Industri (status: aktif)', '2026-05-12 23:16:36'),
(255, 1, 'Mengupdate link sistem: Informasi Seminar Mahasiswa (status: aktif)', '2026-05-12 23:16:37'),
(256, 1, 'Mengupdate link sistem: SISTEM INFORMASI PRODI TEKNIK KOMPUTER (status: aktif)', '2026-05-12 23:16:38'),
(257, 1, 'Mengupdate link sistem: INFORMASI KKN (status: aktif)', '2026-05-12 23:16:39'),
(258, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Proposal', '2026-05-12 23:16:40'),
(259, 1, 'Mengedit dokumen: Format Pengajuan Judul', '2026-05-12 23:16:41'),
(260, 1, 'Mengedit dokumen: Lembar Konsul', '2026-05-12 23:16:41'),
(261, 1, 'Mengedit dokumen: Lembar Pengesahan Proposal JTIK', '2026-05-12 23:16:42'),
(262, 1, 'Mengedit dokumen: VB Seminar Proposal', '2026-05-12 23:16:42'),
(263, 1, 'Mengedit dokumen: Lembar Pengesahan Hasil', '2026-05-12 23:16:43'),
(264, 1, 'Mengedit dokumen: Lembar Pengesahan Revisi Hasil', '2026-05-12 23:16:44'),
(265, 1, 'Mengedit dokumen: Tabulasi Revisi Seminar', '2026-05-12 23:16:44'),
(266, 1, 'Mengedit dokumen: Lembar Pengesahan Skripsi', '2026-05-12 23:16:45'),
(267, 1, 'Mengedit dokumen: Virtual Background Ujian Skripsi', '2026-05-12 23:16:45'),
(268, 1, 'Mengedit dokumen: Lembar Pengesahan Praktik Industri', '2026-05-12 23:16:46'),
(269, 1, 'Mengedit dokumen: Panduan Simpel Skripsi', '2026-05-12 23:16:46'),
(270, 1, 'Mengedit dokumen: Mekanisme Pelaksanaan Ujian', '2026-05-12 23:16:47'),
(271, 1, 'Mengedit dokumen: Virtual Background Seminar Hasil', '2026-05-12 23:16:47'),
(272, 1, 'Mengedit dokumen: Twibbon Ujian Tutup', '2026-05-12 23:16:48'),
(273, 1, 'Mengedit dokumen: Twibbon Ujian Hasil', '2026-05-12 23:16:48'),
(274, 1, 'Mengedit dokumen: Twibbon Ujian Proposal', '2026-05-12 23:16:49'),
(275, 1, 'Mengedit dokumen: lembar ujian', '2026-05-12 23:16:52'),
(276, 1, 'Laporan ID 13 berubah dari diproses ke selesai', '2026-05-12 23:16:52'),
(277, 1, 'Laporan baru: daffa melaporkan link ID 3', '2026-05-13 06:37:25');

-- --------------------------------------------------------

--
-- Table structure for table `log_status_harian`
--

CREATE TABLE `log_status_harian` (
  `id` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `total_link` int(11) DEFAULT NULL,
  `link_aktif` int(11) DEFAULT NULL,
  `link_rusak` int(11) DEFAULT NULL,
  `total_dokumen` int(11) DEFAULT NULL,
  `dokumen_aktif` int(11) DEFAULT NULL,
  `dokumen_rusak` int(11) DEFAULT NULL,
  `health_score` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_status_harian`
--

INSERT INTO `log_status_harian` (`id`, `tanggal`, `total_link`, `link_aktif`, `link_rusak`, `total_dokumen`, `dokumen_aktif`, `dokumen_rusak`, `health_score`) VALUES
(10, '2026-04-06', 9, 1, 8, 18, 7, 11, NULL),
(11, '2026-04-07', 9, 1, 8, 18, 7, 11, NULL),
(12, '2026-04-08', 9, 1, 8, 19, 5, 14, NULL),
(13, '2026-04-09', 9, 1, 8, 19, 5, 14, NULL),
(14, '2026-04-10', 9, 5, 0, 19, 4, 15, NULL),
(15, '2026-04-11', 9, 5, 0, 19, 2, 16, NULL),
(16, '2026-04-13', 9, 5, 0, 19, 2, 16, NULL),
(17, '2026-04-15', 9, 5, 0, 19, 4, 15, NULL),
(18, '2026-04-23', 9, 5, 0, 19, 4, 15, NULL),
(19, '2026-04-28', 9, 7, 0, 19, 4, 15, NULL),
(20, '2026-05-05', 9, 5, 0, 18, 5, 13, NULL),
(21, '2026-05-13', 9, 7, 0, 18, 5, 13, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id_pengumuman` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `tanggal_publish` datetime DEFAULT current_timestamp(),
  `tanggal_berakhir` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `tipe` enum('link_rusak','agenda_jurusan') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id_pengumuman`, `judul`, `isi`, `tanggal_publish`, `tanggal_berakhir`, `created_by`, `status`, `tipe`) VALUES
(1, 'Rapat Evaluasi Akademik', 'Rapat evaluasi akademik semester ganjil bersama dosen dan perwakilan mahasiswa.', '2026-04-27 00:00:00', '2026-05-05 00:00:00', 1, 'nonaktif', 'agenda_jurusan'),
(2, 'Workshop Laravel untuk Pemula', 'Kegiatan pelatihan Laravel dasar untuk meningkatkan kemampuan mahasiswa dalam pengembangan web.', '2026-04-28 00:00:00', '2026-05-10 00:00:00', 1, 'nonaktif', 'agenda_jurusan'),
(3, 'Seminar Nasional Teknologi Informasi', 'Seminar nasional dengan tema perkembangan AI dan Big Data di era digital.', '2026-04-29 00:00:00', '2026-05-12 00:00:00', 1, 'nonaktif', 'agenda_jurusan'),
(4, 'Kunjungan Industri PT Teknologi Nusantara', 'Mahasiswa akan melakukan kunjungan industri untuk memahami proses kerja di perusahaan IT.', '2026-05-01 00:00:00', '2026-05-20 00:00:00', 1, 'aktif', 'agenda_jurusan'),
(5, 'Pelatihan Soft Skill Mahasiswa', 'Pelatihan komunikasi, teamwork, dan leadership untuk mahasiswa jurusan.', '2026-05-02 00:00:00', '2026-05-15 00:00:00', 1, 'aktif', 'agenda_jurusan');

-- --------------------------------------------------------

--
-- Table structure for table `pesan_kaprodi`
--

CREATE TABLE `pesan_kaprodi` (
  `id_pesan` int(11) NOT NULL,
  `id_admin` int(11) DEFAULT NULL,
  `id_link` int(11) DEFAULT NULL,
  `id_dokumen` int(11) DEFAULT NULL,
  `pesan` text DEFAULT NULL,
  `status` enum('terkirim','dibaca') DEFAULT 'terkirim',
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_kaprodi` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesan_kaprodi`
--

INSERT INTO `pesan_kaprodi` (`id_pesan`, `id_admin`, `id_link`, `id_dokumen`, `pesan`, `status`, `waktu`, `id_kaprodi`) VALUES
(1, 1, 2, NULL, 'segera bereskan', 'dibaca', '2026-04-05 17:31:37', 2),
(2, 1, 2, NULL, 'segera bereskan', 'dibaca', '2026-04-05 17:33:18', 2),
(3, 1, 2, NULL, 'Tangani segera', 'dibaca', '2026-04-05 17:47:37', 2),
(4, 1, NULL, 7, 'perbaiki', 'dibaca', '2026-04-05 17:52:10', 2),
(6, 1, 3, NULL, 'tangani ini secepatnya', 'dibaca', '2026-04-27 17:22:33', 2),
(7, 1, 6, NULL, 'tangani ini juga', 'dibaca', '2026-04-27 17:23:12', 2),
(8, 1, NULL, 3, 'Perbaiki segera', 'terkirim', '2026-05-13 00:04:11', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id_berita`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `fk_kategori_berita` (`id_kategori_berita`);

--
-- Indexes for table `dokumen`
--
ALTER TABLE `dokumen`
  ADD PRIMARY KEY (`id_dokumen`),
  ADD KEY `id_kategori` (`id_kategori`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `kategori_berita`
--
ALTER TABLE `kategori_berita`
  ADD PRIMARY KEY (`id_kategori_berita`);

--
-- Indexes for table `kategori_dokumen`
--
ALTER TABLE `kategori_dokumen`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `laporan_link_error`
--
ALTER TABLE `laporan_link_error`
  ADD PRIMARY KEY (`id_laporan`),
  ADD KEY `id_link` (`id_link`);

--
-- Indexes for table `link_sistem`
--
ALTER TABLE `link_sistem`
  ADD PRIMARY KEY (`id_link`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `log_aktivitas_admin`
--
ALTER TABLE `log_aktivitas_admin`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indexes for table `log_status_harian`
--
ALTER TABLE `log_status_harian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id_pengumuman`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `pesan_kaprodi`
--
ALTER TABLE `pesan_kaprodi`
  ADD PRIMARY KEY (`id_pesan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id_berita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `dokumen`
--
ALTER TABLE `dokumen`
  MODIFY `id_dokumen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `kategori_berita`
--
ALTER TABLE `kategori_berita`
  MODIFY `id_kategori_berita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `kategori_dokumen`
--
ALTER TABLE `kategori_dokumen`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `laporan_link_error`
--
ALTER TABLE `laporan_link_error`
  MODIFY `id_laporan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `link_sistem`
--
ALTER TABLE `link_sistem`
  MODIFY `id_link` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `log_aktivitas_admin`
--
ALTER TABLE `log_aktivitas_admin`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=278;

--
-- AUTO_INCREMENT for table `log_status_harian`
--
ALTER TABLE `log_status_harian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id_pengumuman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pesan_kaprodi`
--
ALTER TABLE `pesan_kaprodi`
  MODIFY `id_pesan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `berita`
--
ALTER TABLE `berita`
  ADD CONSTRAINT `berita_ibfk_1` FOREIGN KEY (`id_kategori_berita`) REFERENCES `kategori_berita` (`id_kategori_berita`),
  ADD CONSTRAINT `berita_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `admin` (`id_admin`),
  ADD CONSTRAINT `fk_kategori_berita` FOREIGN KEY (`id_kategori_berita`) REFERENCES `kategori_berita` (`id_kategori_berita`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `dokumen`
--
ALTER TABLE `dokumen`
  ADD CONSTRAINT `dokumen_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_dokumen` (`id_kategori`) ON DELETE SET NULL,
  ADD CONSTRAINT `dokumen_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `admin` (`id_admin`) ON DELETE SET NULL;

--
-- Constraints for table `link_sistem`
--
ALTER TABLE `link_sistem`
  ADD CONSTRAINT `link_sistem_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `admin` (`id_admin`);

--
-- Constraints for table `log_aktivitas_admin`
--
ALTER TABLE `log_aktivitas_admin`
  ADD CONSTRAINT `log_aktivitas_admin_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`);

--
-- Constraints for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD CONSTRAINT `pengumuman_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `admin` (`id_admin`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
