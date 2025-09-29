<?php
require_once __DIR__ . '/../models/Mahasiswa.php';
require_once __DIR__ . '/../database/config.php';

/**
 * Controller untuk mengelola data Mahasiswa
 */
class MahasiswaController {
    private $mahasiswa;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->mahasiswa = new Mahasiswa($this->db);
    }

    /**
     * Menampilkan halaman daftar mahasiswa
     */
    public function index() {
        $data = $this->mahasiswa->read();
        include __DIR__ . '/../views/mahasiswa/index.php';
    }

    /**
     * Menambah data mahasiswa baru
     */
    public function create() {
        if ($_POST) {
            $nim = $_POST['nim'];
            $nama = $_POST['nama'];
            $jurusan = $_POST['jurusan'];

            if ($this->mahasiswa->create($nim, $nama, $jurusan)) {
                header("Location: /mahasiswa.php?success=1");
                exit();
            } else {
                $error = "Gagal menambah data mahasiswa";
            }
        }
        include __DIR__ . '/../views/mahasiswa/create.php';
    }

    /**
     * Mengupdate data mahasiswa
     */
    public function update() {
        if ($_POST) {
            $nim = $_POST['nim'];
            $nama = $_POST['nama'];
            $jurusan = $_POST['jurusan'];

            if ($this->mahasiswa->update($nim, $nama, $jurusan)) {
                header("Location: /mahasiswa.php?updated=1");
                exit();
            } else {
                $error = "Gagal mengupdate data mahasiswa";
            }
        }
    }

    /**
     * Menghapus data mahasiswa
     */
    public function delete() {
        if (isset($_GET['nim'])) {
            $nim = $_GET['nim'];
            if ($this->mahasiswa->delete($nim)) {
                header("Location: /mahasiswa.php?deleted=1");
                exit();
            }
        }
    }

    /**
     * Mengambil data mahasiswa berdasarkan NIM (untuk AJAX)
     */
    public function getByNim($nim) {
        return $this->mahasiswa->getByNim($nim);
    }
}
?>
