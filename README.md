# Sistem Manajemen Perkuliahan

Aplikasi web sederhana untuk mengelola database perkuliahan menggunakan PHP, MySQL, HTML, JavaScript, dan TailwindCSS.

## Fitur Utama

- **Dashboard**: Tampilan ringkasan data dengan statistik
- **CRUD Mahasiswa**: Kelola data mahasiswa (Create, Read, Update, Delete)
- **CRUD Mata Kuliah**: Kelola data mata kuliah
- **CRUD Dosen**: Kelola data dosen
- **CRUD Kuliah**: Kelola data kuliah (transaksi)
- **Desain Responsif**: Menggunakan TailwindCSS dengan tema biru-putih
- **Validasi Form**: JavaScript untuk validasi input
- **Konfirmasi Hapus**: Dialog konfirmasi sebelum menghapus data

## Struktur Database

### Tabel Master:

1. **mahasiswa** (nim, nama, jurusan)
2. **matakuliah** (kode_mk, nama_mk, sks)
3. **dosen** (nidn, nama_dosen, fakultas)

### Tabel Transaksi:

4. **kuliah** (id, nim, kode_mk, nidn, semester)

## Struktur File

\`\`\`
project/
├── config/
│ └── database.php # Konfigurasi database
├── models/
│ ├── Mahasiswa.php # Model untuk tabel mahasiswa
│ ├── MataKuliah.php # Model untuk tabel matakuliah
│ ├── Dosen.php # Model untuk tabel dosen
│ └── Kuliah.php # Model untuk tabel kuliah
├── includes/
│ ├── sidebar.php # Header template
│ └── footer.php # Footer template
├── assets/
│ └── js/
│ └── main.js # JavaScript utilities
├── database/
│ ├── schema.sql # Database schema
│ └── sample_data.sql # Data contoh
├── index.php # Dashboard utama
├── mahasiswa.php # Halaman kelola mahasiswa
├── matakuliah.php # Halaman kelola mata kuliah (belum dibuat)
├── dosen.php # Halaman kelola dosen (belum dibuat)
├── kuliah.php # Halaman kelola kuliah (belum dibuat)
└── README.md # Dokumentasi
\`\`\`

## Instalasi

1. **Setup Database:**
   \`\`\`sql
   -- Jalankan file database/schema.sql untuk membuat struktur tabel
   -- Jalankan file database/sample_data.sql untuk data contoh
   \`\`\`

2. **Konfigurasi Database:**

   - Edit file `config/database.php`
   - Sesuaikan host, database name, username, dan password

3. **Setup Web Server:**
   - Pastikan PHP 7.4+ dan MySQL/MariaDB terinstall
   - Letakkan semua file di document root web server
   - Akses melalui browser: `http://localhost/project-folder/`

## Teknologi yang Digunakan

- **Backend**: PHP 7.4+ dengan PDO
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, JavaScript ES6+
- **Styling**: TailwindCSS (via CDN)
- **Icons**: Heroicons (SVG)

## Fitur Keamanan

- Prepared statements untuk mencegah SQL injection
- Input validation dan sanitization
- Foreign key constraints untuk integritas data
- CSRF protection (dapat ditambahkan)

## Pengembangan Selanjutnya

- [ ] Halaman matakuliah.php
- [ ] Halaman dosen.php
- [ ] Halaman kuliah.php
- [ ] Sistem login dan autentikasi
- [ ] Export data ke Excel/PDF
- [ ] Pencarian dan filter data
- [ ] Pagination untuk data besar
- [ ] Audit trail untuk tracking perubahan
