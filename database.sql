CREATE DATABASE umkm_keuangan;

USE umkm_keuangan;

CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
nama VARCHAR(100),
username VARCHAR(50),
password VARCHAR(100)
);

INSERT INTO users VALUES
(1,'Admin','admin','12345'),
(2,'Kasir','kasir','12345');

CREATE TABLE transaksi (
id INT AUTO_INCREMENT PRIMARY KEY,
keterangan VARCHAR(100),
tipe VARCHAR(20),
jumlah INT,
tanggal DATE
);