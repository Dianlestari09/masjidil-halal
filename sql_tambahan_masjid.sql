-- ==========================================
-- SQL TAMBAHAN UNTUK FITUR MASJID PROFESSIONAL
-- Tanggal: 01-01-2026
-- ==========================================

-- 1. TABLE WAKTU SHOLAT
CREATE TABLE IF NOT EXISTS `waktu_sholat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hari` varchar(20) NOT NULL,
  `subuh` varchar(10) NOT NULL,
  `dzuhur` varchar(10) NOT NULL,
  `ashar` varchar(10) NOT NULL,
  `magrib` varchar(10) NOT NULL,
  `isya` varchar(10) NOT NULL,
  `tanggal_update` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert data awal waktu sholat
INSERT INTO `waktu_sholat` (`hari`, `subuh`, `dzuhur`, `ashar`, `magrib`, `isya`) VALUES
('Senin', '04:45', '12:15', '15:30', '18:15', '19:30'),
('Selasa', '04:45', '12:15', '15:30', '18:15', '19:30'),
('Rabu', '04:45', '12:15', '15:30', '18:15', '19:30'),
('Kamis', '04:45', '12:15', '15:30', '18:15', '19:30'),
('Jumat', '04:45', '12:15', '15:30', '18:15', '19:30'),
('Sabtu', '04:45', '12:15', '15:30', '18:15', '19:30'),
('Minggu', '04:45', '12:15', '15:30', '18:15', '19:30');

-- ==========================================
-- 2. TABLE STRUKTUR PENGURUS
-- ==========================================
CREATE TABLE IF NOT EXISTS `struktur_pengurus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `jabatan` varchar(100) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nomor_hp` varchar(20),
  `periode_awal` year DEFAULT NULL,
  `periode_akhir` year DEFAULT NULL,
  `foto` varchar(255),
  `deskripsi` text,
  `urutan` int(3) DEFAULT 0,
  `status_aktif` tinyint(1) DEFAULT 1,
  `tanggal_dibuat` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert struktur pengurus awal
INSERT INTO `struktur_pengurus` (`jabatan`, `nama`, `urutan`, `status_aktif`) VALUES
('Ketua Remas', 'Nama Ketua', 1, 1),
('Wakil Ketua', 'Nama Wakil Ketua', 2, 1),
('Sekretaris', 'Nama Sekretaris', 3, 1),
('Bendahara', 'Nama Bendahara', 4, 1),
('Seksi Pendidikan', 'Nama Ketua Pendidikan', 5, 1),
('Seksi Dakwah', 'Nama Ketua Dakwah', 6, 1);

-- ==========================================
-- 3. TABLE DENAH MASJID
-- ==========================================
CREATE TABLE IF NOT EXISTS `denah_masjid` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_ruangan` varchar(150) NOT NULL,
  `deskripsi` text,
  `foto_denah` varchar(255),
  `luas` decimal(10,2),
  `kapasitas` int(11),
  `status` varchar(20) DEFAULT 'aktif',
  `urutan` int(3) DEFAULT 0,
  `tanggal_update` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert data denah awal
INSERT INTO `denah_masjid` (`nama_ruangan`, `deskripsi`, `luas`, `kapasitas`, `status`) VALUES
('Ruang Sholat Utama', 'Area sholat utama dengan kapasitas besar', 500, 1000, 'aktif'),
('Ruang Wudhu', 'Area tempat wudhu berseih diri', 80, 200, 'aktif'),
('Ruang Belajar', 'Ruang kelas untuk mengaji anak dan dewasa', 150, 100, 'aktif');

-- ==========================================
-- 4. TABLE JADWAL IMAM DAN KHUTBAH
-- ==========================================
CREATE TABLE IF NOT EXISTS `jadwal_imam` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `nama_imam` varchar(100) NOT NULL,
  `nama_khutbah` varchar(100),
  `nama_bilal` varchar(100),
  `nama_pengganti` varchar(100),
  `catatan` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tanggal` (`tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- 5. TABLE PEMASUKAN PENGELUARAN
-- ==========================================
CREATE TABLE IF NOT EXISTS `keuangan_masjid` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `jenis` enum('pemasukan','pengeluaran') NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `sumber_tujuan` varchar(150),
  `jumlah` decimal(12,2) NOT NULL,
  `keterangan` text,
  `bukti` varchar(255),
  `dicatat_oleh` varchar(100),
  `tanggal_catat` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tanggal` (`tanggal`),
  KEY `jenis` (`jenis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- 6. TABLE PROGRES PEMBANGUNAN
-- ==========================================
CREATE TABLE IF NOT EXISTS `progres_pembangunan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_proyek` varchar(150) NOT NULL,
  `deskripsi` text,
  `tgl_mulai` date,
  `tgl_target_selesai` date,
  `tgl_selesai` date,
  `persentase` int(3) DEFAULT 0,
  `total_anggaran` decimal(15,2),
  `realisasi_anggaran` decimal(15,2),
  `foto` varchar(255),
  `status` enum('direncanakan','dalam_proses','selesai') DEFAULT 'direncanakan',
  `pic` varchar(100),
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- 7. TABLE FAMILY CORNER (Keluarga Besar)
-- ==========================================
CREATE TABLE IF NOT EXISTS `family_corner` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kegiatan` varchar(150) NOT NULL,
  `deskripsi` text,
  `kategori` varchar(50),
  `tanggal_acara` date,
  `jam_mulai` time,
  `jam_selesai` time,
  `lokasi` varchar(150),
  `kuota` int(11),
  `jumlah_peserta` int(11) DEFAULT 0,
  `foto` varchar(255),
  `penanggung_jawab` varchar(100),
  `nomor_telepon` varchar(20),
  `status` enum('akan_datang','sedang_berlangsung','selesai') DEFAULT 'akan_datang',
  `tanggal_dibuat` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert program keluarga awal
INSERT INTO `family_corner` (`nama_kegiatan`, `kategori`, `lokasi`, `status`) VALUES
('Kelas Mengaji Anak', 'Pendidikan', 'Ruang Belajar', 'akan_datang'),
('Usaha Ekonomi Keluarga', 'Pemberdayaan', 'Ruang Serbaguna', 'akan_datang'),
('Olahraga Keluarga', 'Kesehatan', 'Halaman Masjid', 'akan_datang');

-- ==========================================
-- 8. TABLE OPEN DONASI
-- ==========================================
CREATE TABLE IF NOT EXISTS `open_donasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_campaign` varchar(150) NOT NULL,
  `deskripsi` text,
  `kategori` varchar(100),
  `target_donasi` decimal(15,2),
  `metode_pembayaran` text,
  `link_publikasi` varchar(255),
  `penanggung_jawab` varchar(100),
  `nomor_kontak` varchar(20),
  `status` enum('aktif','selesai','ditutup') DEFAULT 'aktif',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert campaign donasi awal
INSERT INTO `open_donasi` (`nama_campaign`, `kategori`, `target_donasi`, `metode_pembayaran`, `status`) VALUES
('Pembangunan Ruang Belajar Anak', 'Pembangunan', 50000000, 'transfer bank,tunai,e-wallet', 'aktif'),
('Bantuan Yatim Piatu', 'Sosial', 20000000, 'transfer bank,tunai', 'aktif'),
('Pembiayaan Pendidikan', 'Pendidikan', 30000000, 'transfer bank,tunai,e-wallet', 'aktif');

-- ==========================================
-- 9. TABLE DONATUR (untuk tracking donasi)
-- ==========================================
CREATE TABLE IF NOT EXISTS `donatur` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `campaign_id` int(11),
  `nama_donatur` varchar(100) NOT NULL,
  `email` varchar(100),
  `nomor_hp` varchar(20),
  `jumlah_donasi` decimal(12,2) NOT NULL,
  `metode_bayar` varchar(50),
  `tanggal_donasi` date,
  `bukti_transfer` varchar(255),
  `anonim` tinyint(1) DEFAULT 0,
  `ucapan` text,
  `status_terima` enum('pending','terverifikasi','ditolak') DEFAULT 'pending',
  `tanggal_dibuat` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`campaign_id`) REFERENCES `open_donasi`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- 10. TABLE GALERI KEGIATAN (untuk progres dan family corner)
-- ==========================================
CREATE TABLE IF NOT EXISTS `galeri_kegiatan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text,
  `kategori` varchar(50),
  `foto` varchar(255) NOT NULL,
  `tanggal_kegiatan` date,
  `lokasi` varchar(150),
  `dibuat_tanggal` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- SELESAI - Siap digunakan
-- ==========================================
