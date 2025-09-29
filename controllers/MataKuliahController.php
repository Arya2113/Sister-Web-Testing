<?php
require_once __DIR__ . '/../models/MataKuliah.php';
require_once __DIR__ . '/../database/config.php';

/**
 * Controller untuk mengelola data Mata Kuliah
 */
class MataKuliahController {
    private $matakuliah;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->matakuliah = new MataKuliah($this->db);
    }

    public function index() {
        $data = $this->matakuliah->read();
        include __DIR__ . '/../views/matakuliah/index.php';
    }

    public function create() {
        if ($_POST) {
            $kode_mk = $_POST['kode_mk'];
            $nama_mk = $_POST['nama_mk'];
            $sks = $_POST['sks'];

            if ($this->matakuliah->create($kode_mk, $nama_mk, $sks)) {
                header("Location: /matakuliah.php?success=1");
                exit();
            }
        }
    }

    public function update() {
        if ($_POST) {
            $kode_mk = $_POST['kode_mk'];
            $nama_mk = $_POST['nama_mk'];
            $sks = $_POST['sks'];

            if ($this->matakuliah->update($kode_mk, $nama_mk, $sks)) {
                header("Location: /matakuliah.php?updated=1");
                exit();
            }
        }
    }

    public function delete() {
        if (isset($_GET['kode_mk'])) {
            $kode_mk = $_GET['kode_mk'];
            if ($this->matakuliah->delete($kode_mk)) {
                header("Location: /matakuliah.php?deleted=1");
                exit();
            }
        }
    }
}
?>
