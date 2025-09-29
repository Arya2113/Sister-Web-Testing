<?php
require_once __DIR__ . '/../models/Dosen.php';
require_once __DIR__ . '/../database/config.php';

/**
 * Controller untuk mengelola data Dosen
 */
class DosenController {
    private $dosen;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->dosen = new Dosen($this->db);
    }

    public function index() {
        $data = $this->dosen->read();
        include __DIR__ . '/../views/dosen/index.php';
    }

    public function create() {
        if ($_POST) {
            $nidn = $_POST['nidn'];
            $nama_dosen = $_POST['nama_dosen'];
            $fakultas = $_POST['fakultas'];

            if ($this->dosen->create($nidn, $nama_dosen, $fakultas)) {
                header("Location: /dosen.php?success=1");
                exit();
            }
        }
    }

    public function update() {
        if ($_POST) {
            $nidn = $_POST['nidn'];
            $nama_dosen = $_POST['nama_dosen'];
            $fakultas = $_POST['fakultas'];

            if ($this->dosen->update($nidn, $nama_dosen, $fakultas)) {
                header("Location: /dosen.php?updated=1");
                exit();
            }
        }
    }

    public function delete() {
        if (isset($_GET['nidn'])) {
            $nidn = $_GET['nidn'];
            if ($this->dosen->delete($nidn)) {
                header("Location: /dosen.php?deleted=1");
                exit();
            }
        }
    }
}
?>
