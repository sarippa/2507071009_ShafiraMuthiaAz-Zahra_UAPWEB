CREATE DATABASE IF NOT EXISTS db_uap_simlab;
USE db_uap_simlab;

CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(50) UNIQUE,
  email VARCHAR(100),
  password VARCHAR(255)
);

CREATE TABLE peminjaman (
  id INT PRIMARY KEY AUTO_INCREMENT,
  kode_alat VARCHAR(20),
  nama_alat VARCHAR(100),
  kategori VARCHAR(50),
  jumlah INT,
  kondisi VARCHAR(30),
  perlengkapan VARCHAR(150),
  tanggal_pinjam DATE,
  jam_pinjam TIME,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
