-- =========================================================
-- Database : db_sp_wifi
-- Sistem Pakar Diagnosis Gangguan Jaringan WiFi
-- Metode   : Certainty Factor
-- =========================================================

CREATE DATABASE IF NOT EXISTS db_sp_wifi CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_sp_wifi;

DROP TABLE IF EXISTS riwayat;
DROP TABLE IF EXISTS basis_pengetahuan;
DROP TABLE IF EXISTS gangguan;
DROP TABLE IF EXISTS gejala;
DROP TABLE IF EXISTS admin;

-- ---------------------------------------------------------
-- Tabel admin (login pakar/admin)
-- username: admin | password: admin123
-- ---------------------------------------------------------
CREATE TABLE admin (
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama     VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

INSERT INTO admin (username, password, nama) VALUES
('admin', '$2y$10$1isJjw1rUftL6xxhRQeVuuikcpv8ybXVRdkfj3I1u/ulogjzmmmky', 'Administrator');

-- ---------------------------------------------------------
-- Tabel gejala (fakta)
-- ---------------------------------------------------------
CREATE TABLE gejala (
  id_gejala   INT AUTO_INCREMENT PRIMARY KEY,
  kode_gejala VARCHAR(5)   NOT NULL UNIQUE,
  nama_gejala VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT INTO gejala (kode_gejala, nama_gejala) VALUES
('G01', 'Nama WiFi (SSID) tidak muncul di daftar jaringan'),
('G02', 'Lampu power pada router/modem mati'),
('G03', 'Router terasa sangat panas atau sering restart sendiri'),
('G04', 'WiFi terhubung tetapi tidak ada akses internet'),
('G05', 'Lampu LOS pada modem menyala merah'),
('G06', 'Lampu PON pada modem berkedip terus atau mati'),
('G07', 'Lampu indikator internet pada modem mati'),
('G08', 'Koneksi sering putus-sambung'),
('G09', 'Sinyal WiFi lemah (1-2 bar) di lokasi tertentu'),
('G10', 'Perangkat jauh dari router atau terhalang tembok tebal'),
('G11', 'Kecepatan internet sangat lambat'),
('G12', 'Banyak perangkat terhubung bersamaan'),
('G13', 'Lambat terutama pada jam sibuk (sore/malam hari)'),
('G14', 'Gagal terhubung ke WiFi meskipun nama WiFi terlihat'),
('G15', 'Muncul pesan password salah atau gagal autentikasi'),
('G16', 'Perangkat mendapat IP 169.254.x.x atau terus "Obtaining IP address"'),
('G17', 'Situs web tidak bisa dibuka, tetapi aplikasi chat masih berjalan'),
('G18', 'Hanya satu perangkat yang bermasalah, perangkat lain normal'),
('G19', 'Semua perangkat yang terhubung mengalami gangguan yang sama'),
('G20', 'Gangguan muncul setelah listrik padam atau cuaca buruk (hujan/petir)');

-- ---------------------------------------------------------
-- Tabel gangguan (kesimpulan) beserta solusi
-- ---------------------------------------------------------
CREATE TABLE gangguan (
  id_gangguan   INT AUTO_INCREMENT PRIMARY KEY,
  kode_gangguan VARCHAR(5)   NOT NULL UNIQUE,
  nama_gangguan VARCHAR(255) NOT NULL,
  keterangan    TEXT,
  solusi        TEXT
) ENGINE=InnoDB;

INSERT INTO gangguan (kode_gangguan, nama_gangguan, keterangan, solusi) VALUES
('P01', 'Router/Modem Mati atau Adaptor Rusak',
 'Perangkat tidak mendapat daya listrik sehingga WiFi tidak dipancarkan.',
 'Periksa stopkontak dan kabel adaptor. Coba adaptor lain dengan tegangan yang sama. Jika lampu tetap mati, perangkat kemungkinan rusak dan perlu diganti/diservis.'),
('P02', 'Router Overheat / Perangkat Tidak Stabil',
 'Suhu perangkat terlalu tinggi sehingga router restart sendiri dan koneksi tidak stabil.',
 'Letakkan router di tempat bersirkulasi udara baik, jauhkan dari sinar matahari, matikan 10-15 menit lalu nyalakan kembali. Perbarui firmware bila tersedia.'),
('P03', 'Kabel Fiber Optik Putus / Redaman Tinggi',
 'Gangguan pada jalur fisik dari ISP ke rumah pelanggan (kabel drop core putus, tertekuk, atau konektor kotor).',
 'Periksa kabel fiber dari ODP ke modem, pastikan tidak tertekuk atau terjepit. Hubungi teknisi ISP untuk pengecekan redaman dan penyambungan ulang (splicing).'),
('P04', 'Gangguan Registrasi Modem (ONT) ke ISP',
 'Modem tidak berhasil terdaftar atau terautentikasi ke perangkat OLT milik ISP.',
 'Restart modem. Jika lampu PON masih berkedip, hubungi ISP untuk pengecekan registrasi/konfigurasi ONT di sisi OLT.'),
('P05', 'Jangkauan Sinyal Kurang / Interferensi',
 'Sinyal WiFi melemah karena jarak, penghalang fisik, atau gangguan dari perangkat lain.',
 'Pindahkan router ke tengah ruangan dan posisi lebih tinggi. Ganti channel WiFi yang tidak padat. Gunakan repeater/access point tambahan atau pita 2.4 GHz untuk jarak jauh.'),
('P06', 'Bandwidth Penuh / Kelebihan Pengguna',
 'Kapasitas paket internet tidak mencukupi untuk jumlah perangkat dan aktivitas pengguna.',
 'Batasi jumlah perangkat, atur bandwidth per perangkat (QoS/limit), hentikan unduhan besar pada jam sibuk, atau tingkatkan paket internet.'),
('P07', 'Password WiFi Salah / Telah Diubah',
 'Perangkat gagal autentikasi karena kata sandi tidak sesuai.',
 'Pastikan password diketik dengan benar (huruf besar/kecil). Pilih "Forget network" lalu sambungkan ulang. Jika lupa, reset/ubah password melalui halaman admin router.'),
('P08', 'DHCP Bermasalah / Konflik Alamat IP',
 'Perangkat tidak mendapat alamat IP yang valid dari router.',
 'Restart router. Matikan lalu nyalakan WiFi di perangkat. Pastikan layanan DHCP router aktif dan kapasitas IP pool cukup. Hindari pengaturan IP statis yang bentrok.'),
('P09', 'DNS Bermasalah',
 'Nama domain tidak dapat diterjemahkan menjadi alamat IP sehingga situs tidak terbuka.',
 'Ganti DNS ke server publik (misalnya 8.8.8.8 atau 1.1.1.1), lakukan flush DNS pada perangkat, lalu restart router.'),
('P10', 'Masalah pada Perangkat Pengguna',
 'Gangguan berasal dari perangkat pengguna (adapter WiFi, driver, atau pengaturan), bukan dari jaringan.',
 'Restart perangkat, nonaktifkan mode pesawat/hemat daya, perbarui atau instal ulang driver WiFi, lalu sambungkan ulang ke jaringan.');

-- ---------------------------------------------------------
-- Tabel basis pengetahuan Certainty Factor
-- CF pakar = MB - MD
-- ---------------------------------------------------------
CREATE TABLE basis_pengetahuan (
  id_basis    INT AUTO_INCREMENT PRIMARY KEY,
  id_gangguan INT NOT NULL,
  id_gejala   INT NOT NULL,
  mb          DECIMAL(3,2) NOT NULL,
  md          DECIMAL(3,2) NOT NULL,
  UNIQUE KEY uk_relasi (id_gangguan, id_gejala),
  FOREIGN KEY (id_gangguan) REFERENCES gangguan(id_gangguan) ON DELETE CASCADE,
  FOREIGN KEY (id_gejala) REFERENCES gejala(id_gejala) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO basis_pengetahuan (id_gangguan, id_gejala, mb, md) VALUES
(1, 1, 0.80, 0.10),
(1, 2, 0.90, 0.00),
(1, 19, 0.60, 0.20),
(1, 20, 0.60, 0.10),
(2, 3, 0.90, 0.10),
(2, 8, 0.60, 0.20),
(2, 11, 0.50, 0.10),
(2, 19, 0.60, 0.20),
(3, 4, 0.60, 0.20),
(3, 5, 0.90, 0.00),
(3, 7, 0.80, 0.10),
(3, 19, 0.60, 0.20),
(3, 20, 0.60, 0.20),
(4, 4, 0.60, 0.20),
(4, 6, 0.90, 0.10),
(4, 7, 0.70, 0.10),
(4, 19, 0.60, 0.20),
(5, 8, 0.70, 0.10),
(5, 9, 0.90, 0.10),
(5, 10, 0.80, 0.10),
(5, 11, 0.50, 0.10),
(6, 11, 0.70, 0.10),
(6, 12, 0.80, 0.10),
(6, 13, 0.90, 0.10),
(6, 19, 0.60, 0.20),
(7, 14, 0.70, 0.10),
(7, 15, 0.90, 0.00),
(7, 18, 0.60, 0.20),
(8, 4, 0.60, 0.20),
(8, 14, 0.60, 0.10),
(8, 16, 0.90, 0.00),
(9, 4, 0.60, 0.20),
(9, 17, 0.90, 0.10),
(9, 19, 0.50, 0.10),
(10, 1, 0.70, 0.10),
(10, 8, 0.50, 0.10),
(10, 14, 0.60, 0.10),
(10, 18, 0.90, 0.10);

-- ---------------------------------------------------------
-- Tabel riwayat konsultasi
-- ---------------------------------------------------------
CREATE TABLE riwayat (
  id_riwayat   INT AUTO_INCREMENT PRIMARY KEY,
  nama_user    VARCHAR(100) NOT NULL,
  tanggal      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  gejala_dipilih TEXT NOT NULL,
  hasil        VARCHAR(255) NOT NULL,
  nilai_cf     DECIMAL(6,4) NOT NULL DEFAULT 0
) ENGINE=InnoDB;
