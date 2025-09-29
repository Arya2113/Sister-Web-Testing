<?php
require_once __DIR__ . '/../database/config.php';

/**
 * Base Model Class
 * Kelas dasar untuk semua model dengan fungsi CRUD umum
 */
abstract class BaseModel {
    protected $conn;
    protected $table_name;
    protected $primary_key;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Mengambil semua data dari tabel
     */
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY " . $this->primary_key;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil data berdasarkan ID
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE " . $this->primary_key . " = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Menghapus data berdasarkan ID
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE " . $this->primary_key . " = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }

    /**
     * Menghitung total record
     */
    public function count() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
}
?>
