CREATE DATABASE tatausaha_paket5;
USE tatausaha_paket5;

CREATE TABLE users(
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100), email VARCHAR(100) UNIQUE,
  password VARCHAR(255), role ENUM('admin','pegawai','user') DEFAULT 'user',
  foto VARCHAR(255), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE pegawai_tu(
  id INT AUTO_INCREMENT PRIMARY KEY,
  nip VARCHAR(20) UNIQUE, nama VARCHAR(100),
  jabatan VARCHAR(50), no_hp VARCHAR(20),
  alamat TEXT, foto VARCHAR(255)
);
CREATE TABLE tujuan_surat(
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_tujuan VARCHAR(100), alamat TEXT, keterangan TEXT
);
CREATE TABLE surat(
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_surat VARCHAR(50), jenis ENUM('masuk','keluar'),
  tanggal DATE, perihal VARCHAR(200), isi TEXT,
  pengirim VARCHAR(100), file_surat VARCHAR(255),
  tujuan_id INT, FOREIGN KEY(tujuan_id) REFERENCES tujuan_surat(id)
);
CREATE TABLE disposisi(
  id INT AUTO_INCREMENT PRIMARY KEY,
  surat_id INT, kepada VARCHAR(100), isi_disposisi TEXT,
  tanggal DATE, status VARCHAR(50),
  FOREIGN KEY(surat_id) REFERENCES surat(id) ON DELETE CASCADE
);
CREATE TABLE arsip_surat(
  id INT AUTO_INCREMENT PRIMARY KEY,
  surat_id INT, lokasi_arsip VARCHAR(100),
  tanggal_arsip DATE, keterangan TEXT,
  FOREIGN KEY(surat_id) REFERENCES surat(id) ON DELETE CASCADE
);
CREATE TABLE pengajuan_surat(
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT, jenis_surat VARCHAR(100),
  keperluan TEXT, status ENUM('diajukan','diproses','selesai','ditolak') DEFAULT 'diajukan',
  tanggal_pengajuan DATE,
  FOREIGN KEY(user_id) REFERENCES users(id)
);
-- User default: admin@sekolah.com / admin123
INSERT INTO users(nama,email,password,role) VALUES('Admin TU','admin@sekolah.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin');