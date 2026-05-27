CREATE DATABASE IF NOT EXISTS db_lectorium;
USE db_lectorium;

CREATE TABLE IF NOT EXISTS buku (
    id_buku INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100) NOT NULL,
    tahun_terbit YEAR NOT NULL,
    stok INT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS anggota (
    id_anggota INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(30) NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS peminjaman (
    id_peminjaman INT AUTO_INCREMENT PRIMARY KEY,
    id_buku INT NOT NULL,
    id_anggota INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NOT NULL,
    status ENUM('Dipinjam', 'Dikembalikan') NOT NULL DEFAULT 'Dipinjam',
    FOREIGN KEY (id_buku) REFERENCES buku(id_buku) ON DELETE CASCADE,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota) ON DELETE CASCADE
);

INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) VALUES
('Violet Evergarden', 'Kana Akatsuki', 'Kyoto Animation', 2015, 5),
('Josee, the Tiger and the Fish', 'Seiko Tanabe', 'Kadokawa', 1985, 3),
('If Cats Disappeared from the World', 'Genki Kawamura', 'Magazine House', 2012, 4);

INSERT INTO anggota (nama, nim, prodi, no_hp) VALUES
('Rico Indra Permana', '230050116', 'Bisnis Digital', '081234567890'),
('Anna Yamada', '230182001', 'Bisnis Digital', '081234567891'),
('Lee Je-Hoon', '230741984', 'Bisnis Digital', '081234567892');
