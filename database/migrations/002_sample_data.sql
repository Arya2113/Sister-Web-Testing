-- Sample Data untuk Testing
-- Data contoh untuk semua tabel

USE perkuliahan_db;

-- Data Mahasiswa
INSERT INTO mahasiswa (nim, nama, jurusan) VALUES 
('2021001', 'Ahmad Rizki Pratama', 'Teknik Informatika'),
('2021002', 'Siti Nurhaliza', 'Sistem Informasi'),
('2021003', 'Budi Santoso', 'Teknik Informatika'),
('2021004', 'Dewi Sartika', 'Sistem Informasi'),
('2021005', 'Andi Wijaya', 'Teknik Komputer')
ON DUPLICATE KEY UPDATE nama=VALUES(nama), jurusan=VALUES(jurusan);

-- Data Mata Kuliah
INSERT INTO matakuliah (kode_mk, nama_mk, sks) VALUES 
('TI001', 'Pemrograman Web', 3),
('TI002', 'Basis Data', 3),
('TI003', 'Algoritma dan Struktur Data', 4),
('SI001', 'Sistem Informasi Manajemen', 2),
('SI002', 'Analisis dan Perancangan Sistem', 3),
('TK001', 'Jaringan Komputer', 3)
ON DUPLICATE KEY UPDATE nama_mk=VALUES(nama_mk), sks=VALUES(sks);

-- Data Dosen
INSERT INTO dosen (nidn, nama_dosen, fakultas) VALUES 
('001', 'Dr. Andi Wijaya, M.Kom', 'Fakultas Teknik'),
('002', 'Prof. Sri Mulyani, Ph.D', 'Fakultas Teknik'),
('003', 'Dr. Bambang Sutrisno, M.Si', 'Fakultas Ekonomi'),
('004', 'Ir. Sari Dewi, M.T', 'Fakultas Teknik'),
('005', 'Dr. Rudi Hartono, M.Kom', 'Fakultas Teknik')
ON DUPLICATE KEY UPDATE nama_dosen=VALUES(nama_dosen), fakultas=VALUES(fakultas);

-- Data Kuliah (Transaksi)
INSERT INTO kuliah (nim, kode_mk, nidn, semester) VALUES 
('2021001', 'TI001', '001', '2024/1'),
('2021001', 'TI002', '002', '2024/1'),
('2021002', 'SI001', '003', '2024/1'),
('2021002', 'TI001', '001', '2024/1'),
('2021003', 'TI002', '002', '2024/1'),
('2021003', 'TI003', '004', '2024/1'),
('2021004', 'SI002', '005', '2024/1'),
('2021005', 'TK001', '004', '2024/1')
ON DUPLICATE KEY UPDATE nidn=VALUES(nidn);
