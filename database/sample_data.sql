-- Sample Data for University Management System
-- Data contoh untuk testing aplikasi

USE perkuliahan_db;

-- Insert sample Mahasiswa data
INSERT INTO mahasiswa (nim, nama, jurusan) VALUES 
('2021001', 'Ahmad Rizki Pratama', 'Teknik Informatika'),
('2021002', 'Siti Nurhaliza', 'Sistem Informasi'),
('2021003', 'Budi Santoso', 'Teknik Informatika'),
('2021004', 'Dewi Sartika', 'Sistem Informasi'),
('2021005', 'Muhammad Fadli', 'Teknik Komputer'),
('2021006', 'Rina Wulandari', 'Teknik Informatika'),
('2021007', 'Andi Setiawan', 'Sistem Informasi'),
('2021008', 'Maya Sari', 'Teknik Komputer');

-- Insert sample MataKuliah data
INSERT INTO matakuliah (kode_mk, nama_mk, sks) VALUES 
('TI001', 'Pemrograman Web', 3),
('TI002', 'Basis Data', 3),
('TI003', 'Algoritma dan Struktur Data', 4),
('SI001', 'Sistem Informasi Manajemen', 2),
('SI002', 'Analisis dan Perancangan Sistem', 3),
('TK001', 'Jaringan Komputer', 3),
('TK002', 'Sistem Operasi', 3),
('UM001', 'Matematika Diskrit', 2),
('UM002', 'Statistika', 2);

-- Insert sample Dosen data
INSERT INTO dosen (nidn, nama_dosen, fakultas) VALUES 
('001', 'Dr. Andi Wijaya, M.Kom', 'Teknik'),
('002', 'Prof. Sri Mulyani, Ph.D', 'Teknik'),
('003', 'Dr. Bambang Sutrisno, M.Si', 'Ekonomi'),
('004', 'Ir. Sari Dewi, M.T', 'Teknik'),
('005', 'Dr. Ahmad Fauzi, M.Kom', 'Teknik'),
('006', 'Dra. Rina Kartika, M.M', 'Ekonomi'),
('007', 'Dr. Budi Rahardjo, M.Sc', 'MIPA'),
('008', 'Prof. Indira Sari, Ph.D', 'MIPA');

-- Insert sample Kuliah data
INSERT INTO kuliah (nim, kode_mk, nidn, semester) VALUES 
('2021001', 'TI001', '001', '2024/1'),
('2021001', 'TI002', '002', '2024/1'),
('2021001', 'UM001', '007', '2024/1'),
('2021002', 'SI001', '003', '2024/1'),
('2021002', 'TI002', '002', '2024/1'),
('2021002', 'UM002', '008', '2024/1'),
('2021003', 'TI003', '005', '2024/1'),
('2021003', 'TK001', '004', '2024/1'),
('2021004', 'SI002', '006', '2024/1'),
('2021004', 'TI001', '001', '2024/1'),
('2021005', 'TK002', '004', '2024/1'),
('2021005', 'TI003', '005', '2024/1'),
('2021006', 'TI001', '001', '2024/1'),
('2021007', 'SI001', '003', '2024/1'),
('2021008', 'TK001', '004', '2024/1');
