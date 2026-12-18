CREATE DATABASE IF NOT EXISTS db_perpustakaan;
USE db_perpustakaan;

CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    edisi VARCHAR(50) NOT NULL,
    stok INT NOT NULL
);

INSERT INTO buku (judul, penulis, edisi, stok) VALUES
('A Study in Scarlet (Penelusuran Benang Merah)', 'Sir Arthur Conan Doyle', 'Edisi Klasik', 7),
('The Hound of the Baskervilles (Anjing Setan)', 'Sir Arthur Conan Doyle', 'Cetakan ke-3', 5),
('The Adventures of Sherlock Holmes', 'Sir Arthur Conan Doyle', 'Edisi Lengkap', 10),
('Murder on the Orient Express (Pembunuhan di Orient Express)', 'Agatha Christie', 'Edisi Terjemahan', 8),
('And Then There Were None (Lalu Semuanya Lenyap)', 'Agatha Christie', 'Edisi Revisi', 6),
('The Murder of Roger Ackroyd (Pembunuhan atas Roger Ackroyd)', 'Agatha Christie', 'Cetakan ke-2', 4);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);