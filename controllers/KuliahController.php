<?php
require_once __DIR__ . '/../models/Kuliah.php';
require_once __DIR__ . '/../models/Mahasiswa.php';
require_once __DIR__ . '/../models/MataKuliah.php';
require_once __DIR__ . '/../models/Dosen.php';
require_once __DIR__ . '/../database/config.php';

/**
 * Controller untuk mengelola data Kuliah (Transaksi)
 */
class KuliahController {
    private $kuliah;
    private $mahasiswa;
    private $matakuliah;
    private $dosen;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->kuliah = new Kuliah($this->db);
        $this->mahasiswa = new Mahasiswa($this->db);
        $this->matakuliah = new MataKuliah($this->db);
        $this->dosen = new Dosen($this->db);
    }

    public function index() {
        $data = $this->kuliah->readWithDetails();
        $mahasiswa_list = $this->mahasiswa->read();
        $matakuliah_list = $this->matakuliah->read();
        $dosen_list = $this->dosen->read();
        
        include __DIR__ . '/../views/kuliah/index.php';
    }

    public function create() {
        if ($_POST) {
            $nim = $_POST['nim'];
            $kode_mk = $_POST['kode_mk'];
            $nidn = $_POST['nidn'];
            $semester = $_POST['semester'];

            if ($this->kuliah->create($nim, $kode_mk, $nidn, $semester)) {
                header("Location: /kuliah.php?success=1");
                exit();
            }
        }
    }

    public function delete() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            if ($this->kuliah->delete($id)) {
                header("Location: /kuliah.php?deleted=1");
                exit();
            }
        }
    }
}
?>
