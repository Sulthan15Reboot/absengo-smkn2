CREATE DATABASE db_absensi_smkn2;

USE db_absensi_smkn2;

-- Tabel Siswa
CREATE TABLE siswa (
    nis VARCHAR(10) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(50) NOT NULL,
    jurusan VARCHAR(50)
);

-- Tabel Absensi
CREATE TABLE absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(10) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(50) NOT NULL,
    status ENUM('HADIR', 'TERLAMBAT', 'SAKIT', 'IZIN', 'ALFA') NOT NULL,
    tanggal DATE NOT NULL,
    waktu TIME NOT NULL,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nis) REFERENCES siswa(nis)
);

-- Insert data contoh siswa SMKN 2 Padang
INSERT INTO siswa (nis, nama, kelas, jurusan) VALUES
('1234567890', 'Ahmad Fauzi', 'XII TKJ 1', 'Teknik Komputer dan Jaringan'),
('0987654321', 'Siti Aisyah', 'XI RPL 2', 'Rekayasa Perangkat Lunak'),
('1122334455', 'Budi Santoso', 'X AKL 3', 'Akuntansi dan Keuangan Lembaga');