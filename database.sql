CREATE DATABASE absensi_face;

USE absensi_face;

CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    nis VARCHAR(20),
    password VARCHAR(255),
    role ENUM('siswa','wali')
);

CREATE TABLE wajah(
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    foto VARCHAR(255),
    status ENUM('pending','approved','rejected')
);

CREATE TABLE absensi(
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    tanggal DATE,
    jam TIME,
    status VARCHAR(20)
);