-- ============================================================================
-- DATABASE SCRIPT: rekam_medis
-- APLIKASI: Rekam Medis Pasien (Ionic + PHP Native)
-- TANGGAL UPDATE: 12 Januari 2026
-- ============================================================================

-- ============================================================================
-- PANDUAN IMPORT (CARA MENGGUNAKAN)
-- ============================================================================
-- 1. Buka XAMPP/WAMP, pastikan MySQL berjalan.
-- 2. Buka phpMyAdmin (http://localhost/phpmyadmin).
-- 3. Klik tab "Import".
-- 4. Pilih file ini (database.sql).
-- 5. Klik "Go" atau "Kirim".
-- 
-- ALTERNATIF (COMMAND LINE):
-- mysql -u root -p < database.sql
-- ============================================================================

-- 1. PERSIAPAN DATABASE
-- Hapus database lama jika ada agar bersih, lalu buat baru
DROP DATABASE IF EXISTS rekam_medis;
CREATE DATABASE rekam_medis CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rekam_medis;

-- ============================================================================
-- 2. STRUKTUR TABEL
-- ============================================================================

-- TABEL USERS: Menyimpan data akun untuk login
-- Password default untuk semua user sample adalah: 'password'
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','staff','dokter') DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABEL RUMAH SAKIT: Master data rumah sakit
CREATE TABLE `rumah_sakit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_rs` varchar(20) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `alamat` text NOT NULL,
  `kota` varchar(100) DEFAULT NULL,
  `provinsi` varchar(100) DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `tipe` enum('A','B','C','D') DEFAULT 'C' COMMENT 'Tipe rumah sakit',
  `akreditasi` enum('Paripurna','Utama','Madya','Dasar','Belum Terakreditasi') DEFAULT 'Belum Terakreditasi',
  `jumlah_tempat_tidur` int(11) DEFAULT 0,
  `website` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_rs` (`kode_rs`),
  KEY `idx_nama` (`nama`),
  KEY `idx_kota` (`kota`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABEL DOKTER: Data profil dokter
CREATE TABLE `dokter` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rumah_sakit_id` int(11) NOT NULL,
  `nip` varchar(30) DEFAULT NULL COMMENT 'Nomor Induk Pegawai',
  `sip` varchar(50) NOT NULL COMMENT 'Surat Izin Praktik',
  `nama` varchar(100) NOT NULL,
  `spesialisasi` varchar(100) NOT NULL,
  `sub_spesialisasi` varchar(100) DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `pendidikan` varchar(150) DEFAULT NULL,
  `tahun_lulus` year(4) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `tarif_konsultasi` decimal(10,2) DEFAULT 0.00,
  `status` enum('aktif','non-aktif','cuti') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sip` (`sip`),
  KEY `idx_rumah_sakit` (`rumah_sakit_id`),
  KEY `idx_nama` (`nama`),
  KEY `idx_spesialisasi` (`spesialisasi`),
  CONSTRAINT `fk_dokter_rumah_sakit` FOREIGN KEY (`rumah_sakit_id`) REFERENCES `rumah_sakit` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABEL JADWAL DOKTER: Jadwal praktek
CREATE TABLE `jadwal_dokter` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `dokter_id` int(11) NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruangan` varchar(50) DEFAULT NULL,
  `kuota_pasien` int(11) DEFAULT 20,
  `status` enum('aktif','libur','penuh') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_dokter` (`dokter_id`),
  KEY `idx_hari` (`hari`),
  CONSTRAINT `fk_jadwal_dokter` FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABEL PASIEN: Data pasien terdaftar
CREATE TABLE `pasien` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `no_rm` varchar(20) NOT NULL COMMENT 'Nomor Rekam Medis',
  `nik` varchar(16) DEFAULT NULL COMMENT 'NIK KTP',
  `nama` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `golongan_darah` enum('A','B','AB','O','Tidak Tahu') DEFAULT 'Tidak Tahu',
  `rhesus` enum('+','-','Tidak Tahu') DEFAULT 'Tidak Tahu',
  `alamat` text NOT NULL,
  `kota` varchar(100) DEFAULT NULL,
  `provinsi` varchar(100) DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pekerjaan` varchar(100) DEFAULT NULL,
  `pendidikan` varchar(50) DEFAULT NULL,
  `status_perkawinan` enum('Belum Kawin','Kawin','Cerai Hidup','Cerai Mati') DEFAULT NULL,
  `nama_kontak_darurat` varchar(100) DEFAULT NULL,
  `hubungan_kontak_darurat` varchar(50) DEFAULT NULL,
  `no_telp_kontak_darurat` varchar(20) DEFAULT NULL,
  `alergi` text DEFAULT NULL COMMENT 'Riwayat alergi obat/makanan',
  `riwayat_penyakit_keluarga` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_rm` (`no_rm`),
  KEY `idx_nik` (`nik`),
  KEY `idx_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABEL PENYAKIT: Master data penyakit (ICD-10)
CREATE TABLE `penyakit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_icd` varchar(10) NOT NULL COMMENT 'ICD-10 Code',
  `nama_penyakit` varchar(200) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gejala_umum` text DEFAULT NULL,
  `penanganan_umum` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_icd` (`kode_icd`),
  KEY `idx_nama` (`nama_penyakit`),
  KEY `idx_kategori` (`kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABEL OBAT: Master data obat/farmasi
CREATE TABLE `obat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_obat` varchar(20) NOT NULL,
  `nama_obat` varchar(150) NOT NULL,
  `nama_generik` varchar(150) DEFAULT NULL,
  `jenis` enum('Tablet','Kapsul','Sirup','Injeksi','Salep','Tetes','Lainnya') NOT NULL,
  `kategori` varchar(100) DEFAULT NULL COMMENT 'Antibiotik, Analgesik, dll',
  `produsen` varchar(100) DEFAULT NULL,
  `satuan` varchar(20) DEFAULT 'box',
  `harga_satuan` decimal(10,2) DEFAULT 0.00,
  `stok` int(11) DEFAULT 0,
  `stok_minimum` int(11) DEFAULT 10,
  `tanggal_kadaluarsa` date DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `efek_samping` text DEFAULT NULL,
  `kontraindikasi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_obat` (`kode_obat`),
  KEY `idx_nama` (`nama_obat`),
  KEY `idx_kategori` (`kategori`),
  KEY `idx_stok` (`stok`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABEL REKAM MEDIS: Riwayat kunjungan pasien
CREATE TABLE `rekam_medis` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `no_rekam_medis` varchar(30) NOT NULL,
  `pasien_id` int(11) NOT NULL,
  `dokter_id` int(11) NOT NULL,
  `rumah_sakit_id` int(11) NOT NULL,
  `penyakit_id` int(11) DEFAULT NULL,
  `tanggal_kunjungan` datetime NOT NULL,
  `keluhan_utama` text NOT NULL,
  `anamnesis` text DEFAULT NULL COMMENT 'Riwayat penyakit sekarang',
  `pemeriksaan_fisik` text DEFAULT NULL,
  `tekanan_darah` varchar(20) DEFAULT NULL,
  `suhu_tubuh` decimal(4,2) DEFAULT NULL,
  `nadi` int(11) DEFAULT NULL COMMENT 'Denyut nadi per menit',
  `pernapasan` int(11) DEFAULT NULL COMMENT 'Frekuensi napas per menit',
  `tinggi_badan` decimal(5,2) DEFAULT NULL COMMENT 'cm',
  `berat_badan` decimal(5,2) DEFAULT NULL COMMENT 'kg',
  `diagnosa` text NOT NULL,
  `diagnosa_sekunder` text DEFAULT NULL,
  `tindakan` text DEFAULT NULL,
  `pemeriksaan_penunjang` text DEFAULT NULL COMMENT 'Lab, Rontgen, dll',
  `catatan_dokter` text DEFAULT NULL,
  `status_kunjungan` enum('Rawat Jalan','Rawat Inap','IGD','Rujukan') DEFAULT 'Rawat Jalan',
  `status_pulang` enum('Sembuh','Membaik','Belum Sembuh','Meninggal','Rujuk') DEFAULT NULL,
  `biaya_pemeriksaan` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_rekam_medis` (`no_rekam_medis`),
  KEY `idx_pasien` (`pasien_id`),
  KEY `idx_dokter` (`dokter_id`),
  KEY `idx_rumah_sakit` (`rumah_sakit_id`),
  KEY `idx_penyakit` (`penyakit_id`),
  KEY `idx_tanggal` (`tanggal_kunjungan`),
  CONSTRAINT `fk_rekam_medis_pasien` FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rekam_medis_dokter` FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rekam_medis_rs` FOREIGN KEY (`rumah_sakit_id`) REFERENCES `rumah_sakit` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rekam_medis_penyakit` FOREIGN KEY (`penyakit_id`) REFERENCES `penyakit` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABEL RESEP OBAT: Detail obat dalam rekam medis
CREATE TABLE `resep_obat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rekam_medis_id` int(11) NOT NULL,
  `obat_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `dosis` varchar(50) NOT NULL COMMENT 'Contoh: 500mg, 2 tablet',
  `frekuensi` varchar(50) NOT NULL COMMENT 'Contoh: 3x sehari',
  `waktu_konsumsi` varchar(100) DEFAULT NULL COMMENT 'Contoh: Sesudah makan',
  `durasi` varchar(50) DEFAULT NULL COMMENT 'Contoh: 7 hari',
  `aturan_pakai` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `harga_satuan` decimal(10,2) DEFAULT 0.00,
  `total_harga` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_rekam_medis` (`rekam_medis_id`),
  KEY `idx_obat` (`obat_id`),
  CONSTRAINT `fk_resep_rekam_medis` FOREIGN KEY (`rekam_medis_id`) REFERENCES `rekam_medis` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_resep_obat` FOREIGN KEY (`obat_id`) REFERENCES `obat` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. VIEWS (Laporan Visualisasi)
-- ============================================================================

-- View untuk Dokter dengan Info Rumah Sakit
CREATE OR REPLACE VIEW `view_dokter_lengkap` AS
SELECT 
  d.id,
  d.rumah_sakit_id,
  rs.nama as nama_rumah_sakit,
  rs.kota as kota_rumah_sakit,
  d.nip,
  d.sip,
  d.nama,
  d.spesialisasi,
  d.sub_spesialisasi,
  d.no_telp,
  d.email,
  d.tarif_konsultasi,
  d.status
FROM dokter d
INNER JOIN rumah_sakit rs ON d.rumah_sakit_id = rs.id;

-- View untuk Rekam Medis Lengkap
CREATE OR REPLACE VIEW `view_rekam_medis_lengkap` AS
SELECT 
  rm.id,
  rm.no_rekam_medis,
  rm.tanggal_kunjungan,
  p.no_rm,
  p.nama as nama_pasien,
  p.tanggal_lahir,
  p.jenis_kelamin,
  d.nama as nama_dokter,
  d.spesialisasi,
  rs.nama as nama_rumah_sakit,
  penyakit.kode_icd,
  penyakit.nama_penyakit,
  rm.keluhan_utama,
  rm.diagnosa,
  rm.status_kunjungan,
  rm.status_pulang,
  rm.biaya_pemeriksaan
FROM rekam_medis rm
INNER JOIN pasien p ON rm.pasien_id = p.id
INNER JOIN dokter d ON rm.dokter_id = d.id
INNER JOIN rumah_sakit rs ON rm.rumah_sakit_id = rs.id
LEFT JOIN penyakit ON rm.penyakit_id = penyakit.id;

-- ============================================================================
-- 4. SEED DATA (DATA AWAL)
-- ============================================================================

-- USER
-- Password hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
-- Password Plain: password
INSERT INTO `users` (`username`, `password`, `nama`, `email`, `role`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@rekammedis.com', 'admin'),
('staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Staff Pendaftaran', 'staff@rekammedis.com', 'staff'),
('dokter', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Ahmad Wijaya', 'dr.ahmad@hospital.com', 'dokter');

-- RUMAH SAKIT
INSERT INTO `rumah_sakit` (`kode_rs`, `nama`, `alamat`, `kota`, `provinsi`, `no_telp`, `email`, `tipe`, `akreditasi`, `jumlah_tempat_tidur`, `website`) VALUES
('RS001', 'RSUD Dr. Soetomo', 'Jl. Mayjen Prof. Dr. Moestopo No.6-8', 'Surabaya', 'Jawa Timur', '031-5501111', 'info@rsuddrsoetomo.go.id', 'A', 'Paripurna', 1200, 'https://rsuddrsoetomo.jatimprov.go.id'),
('RS002', 'RS Siloam Hospitals Surabaya', 'Jl. Raya Gubeng No.70', 'Surabaya', 'Jawa Timur', '031-5032800', 'info@siloamhospitals.com', 'A', 'Paripurna', 350, 'https://siloamhospitals.com'),
('RS003', 'RS Mitra Keluarga Surabaya', 'Jl. Satelit Indah II', 'Surabaya', 'Jawa Timur', '031-7345333', 'info@mitrakeluarga.com', 'B', 'Utama', 200, 'https://mitrakeluarga.com'),
('RS004', 'RSUD Haji Surabaya', 'Jl. Manyar Kertoarjo', 'Surabaya', 'Jawa Timur', '031-5922350', 'haji@surabaya.go.id', 'B', 'Madya', 180, NULL),
('RS005', 'RS Premier Surabaya', 'Jl. Nginden Intan Barat', 'Surabaya', 'Jawa Timur', '031-5993211', 'info@premiersurabaya.com', 'A', 'Paripurna', 280, 'https://premiersurabaya.com');

-- DOKTER
INSERT INTO `dokter` (`rumah_sakit_id`, `sip`, `nama`, `spesialisasi`, `sub_spesialisasi`, `no_telp`, `email`, `tanggal_lahir`, `jenis_kelamin`, `pendidikan`, `tahun_lulus`, `tarif_konsultasi`, `status`) VALUES
(1, 'SIP/001/2020', 'Dr. Ahmad Wijaya, Sp.PD', 'Penyakit Dalam', 'Gastroenterologi', '081234567890', 'dr.ahmad@hospital.com', '1975-05-15', 'L', 'FK Universitas Airlangga', 2000, 250000.00, 'aktif'),
(1, 'SIP/002/2019', 'Dr. Siti Nurhaliza, Sp.A', 'Anak', NULL, '081234567891', 'dr.siti@hospital.com', '1980-08-20', 'P', 'FK Universitas Indonesia', 2005, 200000.00, 'aktif'),
(2, 'SIP/003/2021', 'Dr. Budi Santoso, Sp.JP', 'Jantung dan Pembuluh Darah', 'Kardiologi Intervensi', '081234567892', 'dr.budi@hospital.com', '1978-03-10', 'L', 'FK Universitas Gadjah Mada', 2003, 350000.00, 'aktif'),
(2, 'SIP/004/2020', 'Dr. Rina Maharani, Sp.OG', 'Obstetri dan Ginekologi', NULL, '081234567893', 'dr.rina@hospital.com', '1982-11-25', 'P', 'FK Universitas Airlangga', 2007, 300000.00, 'aktif'),
(3, 'SIP/005/2018', 'Dr. Denny Pratama, Sp.B', 'Bedah Umum', NULL, '081234567894', 'dr.denny@hospital.com', '1976-07-07', 'L', 'FK Universitas Diponegoro', 2001, 400000.00, 'aktif'),
(3, 'SIP/006/2022', 'Dr. Maya Anggraini, Sp.M', 'Mata', NULL, '081234567895', 'dr.maya@hospital.com', '1985-12-12', 'P', 'FK Universitas Padjadjaran', 2010, 250000.00, 'aktif'),
(4, 'SIP/007/2019', 'Dr. Hendra Wijaya, Sp.THT', 'THT', NULL, '081234567896', 'dr.hendra@hospital.com', '1979-04-18', 'L', 'FK Universitas Brawijaya', 2004, 200000.00, 'aktif'),
(5, 'SIP/008/2021', 'Dr. Dewi Lestari, Sp.KK', 'Kulit dan Kelamin', NULL, '081234567897', 'dr.dewi@hospital.com', '1983-09-09', 'P', 'FK Universitas Indonesia', 2008, 225000.00, 'aktif');

-- JADWAL DOKTER
INSERT INTO `jadwal_dokter` (`dokter_id`, `hari`, `jam_mulai`, `jam_selesai`, `ruangan`, `kuota_pasien`, `status`) VALUES
(1, 'Senin', '08:00:00', '12:00:00', 'Poli Penyakit Dalam A', 20, 'aktif'),
(1, 'Rabu', '08:00:00', '12:00:00', 'Poli Penyakit Dalam A', 20, 'aktif'),
(1, 'Jumat', '13:00:00', '17:00:00', 'Poli Penyakit Dalam A', 15, 'aktif'),
(2, 'Selasa', '08:00:00', '12:00:00', 'Poli Anak 1', 25, 'aktif'),
(2, 'Kamis', '08:00:00', '12:00:00', 'Poli Anak 1', 25, 'aktif'),
(3, 'Senin', '13:00:00', '16:00:00', 'Poli Jantung', 15, 'aktif'),
(3, 'Rabu', '13:00:00', '16:00:00', 'Poli Jantung', 15, 'aktif');

-- PASIEN
INSERT INTO `pasien` (`no_rm`, `nik`, `nama`, `tanggal_lahir`, `tempat_lahir`, `jenis_kelamin`, `golongan_darah`, `rhesus`, `alamat`, `kota`, `provinsi`, `no_telp`, `email`, `pekerjaan`, `pendidikan`, `status_perkawinan`, `nama_kontak_darurat`, `hubungan_kontak_darurat`, `no_telp_kontak_darurat`, `alergi`, `riwayat_penyakit_keluarga`) VALUES
('RM0001', '3578012345670001', 'Andi Setiawan', '1990-05-15', 'Surabaya', 'L', 'A', '+', 'Jl. Raya Darmo No. 123', 'Surabaya', 'Jawa Timur', '081234560001', 'andi@email.com', 'Karyawan Swasta', 'S1', 'Kawin', 'Wati Setiawan', 'Istri', '081234560002', 'Tidak ada', 'Diabetes (Ayah)'),
('RM0002', '3578012345670002', 'Siti Rahayu', '1985-08-20', 'Surabaya', 'P', 'O', '+', 'Jl. Ngagel Jaya No. 45', 'Surabaya', 'Jawa Timur', '081234560003', 'siti@email.com', 'Ibu Rumah Tangga', 'SMA', 'Kawin', 'Budi Santoso', 'Suami', '081234560004', 'Seafood', 'Hipertensi (Ibu)'),
('RM0003', '3578012345670003', 'Rudi Hermawan', '1995-03-10', 'Sidoarjo', 'L', 'B', '+', 'Jl. Kenjeran No. 78', 'Surabaya', 'Jawa Timur', '081234560005', 'rudi@email.com', 'Wiraswasta', 'D3', 'Belum Kawin', 'Hermawan', 'Ayah', '081234560006', 'Penisilin', 'Tidak ada'),
('RM0004', '3578012345670004', 'Dewi Kusuma', '2000-11-25', 'Surabaya', 'P', 'AB', '+', 'Jl. Gubeng Kertajaya No. 90', 'Surabaya', 'Jawa Timur', '081234560007', 'dewi@email.com', 'Mahasiswa', 'S1', 'Belum Kawin', 'Kusuma', 'Ibu', '081234560008', 'Tidak ada', 'Tidak ada'),
('RM0005', '3578012345670005', 'Bambang Wijaya', '1970-07-07', 'Gresik', 'L', 'A', '+', 'Jl. Wonokromo No. 156', 'Surabaya', 'Jawa Timur', '081234560009', 'bambang@email.com', 'Pensiunan', 'S1', 'Kawin', 'Endang Wijaya', 'Istri', '081234560010', 'Sulfa', 'Diabetes, Hipertensi (Kedua Orang Tua)');

-- PENYAKIT (ICD-10)
INSERT INTO `penyakit` (`kode_icd`, `nama_penyakit`, `kategori`, `deskripsi`, `gejala_umum`, `penanganan_umum`) VALUES
('A09', 'Diare dan Gastroenteritis', 'Penyakit Infeksi', 'Infeksi saluran pencernaan yang menyebabkan diare', 'Diare, mual, muntah, kram perut', 'Rehidrasi, antibiotik jika diperlukan'),
('I10', 'Hipertensi Esensial', 'Penyakit Jantung', 'Tekanan darah tinggi tanpa penyebab yang jelas', 'Sakit kepala, pusing, pandangan kabur', 'Obat antihipertensi, diet rendah garam'),
('E11', 'Diabetes Mellitus Tipe 2', 'Penyakit Metabolik', 'Gangguan metabolisme gula darah', 'Sering haus, sering buang air kecil, lemas', 'Kontrol gula darah, obat antidiabetes, diet'),
('J00', 'Nasofaringitis Akut (Common Cold)', 'Penyakit Pernapasan', 'Pilek atau selesma biasa', 'Hidung tersumbat, bersin, batuk ringan', 'Istirahat, minum banyak air, simptomatis'),
('K29', 'Gastritis dan Duodenitis', 'Penyakit Pencernaan', 'Peradangan lambung', 'Nyeri ulu hati, mual, kembung', 'Antasida, PPI, diet'),
('M54', 'Dorsalgia (Nyeri Punggung)', 'Penyakit Muskuloskeletal', 'Nyeri pada punggung', 'Nyeri punggung, kaku', 'Analgesik, fisioterapi'),
('H10', 'Konjungtivitis', 'Penyakit Mata', 'Peradangan pada konjungtiva mata', 'Mata merah, gatal, berair', 'Tetes mata antibiotik atau antivirus'),
('J06', 'Infeksi Saluran Pernapasan Atas Akut', 'Penyakit Pernapasan', 'ISPA berbagai lokasi', 'Batuk, pilek, demam, sakit tenggorokan', 'Simptomatis, antibiotik jika bakteri'),
('N39', 'Gangguan Saluran Kemih', 'Penyakit Urologi', 'Infeksi atau gangguan saluran kemih', 'Nyeri saat buang air kecil, sering BAK', 'Antibiotik, hidrasi'),
('R50', 'Demam', 'Gejala Umum', 'Peningkatan suhu tubuh', 'Demam, menggigil, lemas', 'Antipiretik, cari penyebab');

-- OBAT
INSERT INTO `obat` (`kode_obat`, `nama_obat`, `nama_generik`, `jenis`, `kategori`, `produsen`, `satuan`, `harga_satuan`, `stok`, `stok_minimum`, `deskripsi`, `efek_samping`) VALUES
('OBT001', 'Paracetamol 500mg', 'Paracetamol', 'Tablet', 'Analgesik', 'Kimia Farma', 'strip', 5000.00, 500, 50, 'Obat pereda nyeri dan penurun demam', 'Mual, ruam kulit (jarang)'),
('OBT002', 'Amoxicillin 500mg', 'Amoxicillin', 'Kapsul', 'Antibiotik', 'Indofarma', 'strip', 15000.00, 300, 30, 'Antibiotik golongan penisilin', 'Diare, mual, ruam'),
('OBT003', 'Metformin 500mg', 'Metformin', 'Tablet', 'Antidiabetes', 'Dexa Medica', 'strip', 8000.00, 250, 25, 'Obat diabetes tipe 2', 'Mual, diare, kembung'),
('OBT004', 'Amlodipine 5mg', 'Amlodipine', 'Tablet', 'Antihipertensi', 'Kalbe Farma', 'strip', 12000.00, 200, 20, 'Obat tekanan darah tinggi', 'Pusing, bengkak kaki'),
('OBT005', 'Omeprazole 20mg', 'Omeprazole', 'Kapsul', 'PPI', 'Sanbe Farma', 'strip', 10000.00, 180, 20, 'Obat maag dan GERD', 'Sakit kepala, konstipasi'),
('OBT006', 'OBH Sirup 100ml', 'Succus Liquiritiae', 'Sirup', 'Antitusif', 'Kimia Farma', 'botol', 18000.00, 150, 15, 'Obat batuk', 'Mengantuk'),
('OBT007', 'CTM 4mg', 'Chlorpheniramine Maleate', 'Tablet', 'Antihistamin', 'Indofarma', 'strip', 3000.00, 400, 40, 'Obat alergi', 'Mengantuk'),
('OBT008', 'Antasida Sirup 100ml', 'Antasida DOEN', 'Sirup', 'Antasida', 'Kalbe Farma', 'botol', 12000.00, 100, 10, 'Obat maag', 'Konstipasi'),
('OBT009', 'Ibuprofen 400mg', 'Ibuprofen', 'Tablet', 'Analgesik', 'Dexa Medica', 'strip', 8000.00, 350, 35, 'Obat pereda nyeri dan antiinflamasi', 'Nyeri lambung, mual'),
('OBT010', 'Vitamin C 500mg', 'Ascorbic Acid', 'Tablet', 'Vitamin', 'Kalbe Farma', 'strip', 6000.00, 600, 60, 'Suplemen vitamin C', 'Tidak ada');

-- REKAM MEDIS
INSERT INTO `rekam_medis` (`no_rekam_medis`, `pasien_id`, `dokter_id`, `rumah_sakit_id`, `penyakit_id`, `tanggal_kunjungan`, `keluhan_utama`, `anamnesis`, `pemeriksaan_fisik`, `tekanan_darah`, `suhu_tubuh`, `nadi`, `pernapasan`, `tinggi_badan`, `berat_badan`, `diagnosa`, `tindakan`, `status_kunjungan`, `status_pulang`, `biaya_pemeriksaan`) VALUES
('RM2024010001', 1, 1, 1, 2, '2024-01-10 09:30:00', 'Sakit kepala dan pusing', 'Pasien mengeluh sakit kepala sejak 3 hari yang lalu, pusing terutama pagi hari', 'Keadaan umum baik, compos mentis', '160/100', 36.8, 82, 20, 170.00, 75.00, 'Hipertensi Grade II', 'Edukasi diet rendah garam, olahraga teratur', 'Rawat Jalan', 'Membaik', 250000.00),
('RM2024010002', 2, 2, 1, 4, '2024-01-11 10:15:00', 'Anak demam dan batuk pilek', 'Demam sejak 2 hari, batuk berdahak, pilek', 'Keadaan umum: tampak sakit ringan', '110/70', 38.2, 95, 24, NULL, NULL, 'ISPA (Infeksi Saluran Pernapasan Atas)', 'Istirahat, minum banyak air putih', 'Rawat Jalan', 'Membaik', 200000.00),
('RM2024010003', 3, 3, 2, NULL, '2024-01-12 14:00:00', 'Nyeri dada', 'Nyeri dada kiri menjalar ke lengan, sesak napas ringan', 'Keadaan umum baik, TD tinggi', '150/95', 36.5, 88, 22, 175.00, 80.00, 'Angina Pectoris Suspek', 'EKG, Lab Enzim Jantung, Rujuk ke Sp.JP', 'Rawat Jalan', 'Rujuk', 350000.00);

-- RESEP OBAT
INSERT INTO `resep_obat` (`rekam_medis_id`, `obat_id`, `jumlah`, `dosis`, `frekuensi`, `waktu_konsumsi`, `durasi`, `aturan_pakai`, `harga_satuan`, `total_harga`) VALUES
(1, 4, 2, '5mg', '1x sehari', 'Pagi hari', '30 hari', 'Diminum rutin setiap pagi', 12000.00, 24000.00),
(2, 1, 1, '500mg', '3x sehari', 'Bila demam', '5 hari', 'Diminum saat demam saja', 5000.00, 5000.00),
(2, 6, 1, '1 sendok makan', '3x sehari', 'Sesudah makan', '5 hari', 'Kocok dahulu sebelum diminum', 18000.00, 18000.00),
(2, 7, 1, '4mg', '2x sehari', 'Pagi dan malam', '3 hari', 'Hati-hati mengantuk', 3000.00, 3000.00);

-- ============================================================================
-- SELESAI
-- ============================================================================
