<?php
/**
 * Model untuk tabel Kuliah (Transaksi)
 */

class Kuliah {
    private $conn;
    private $table_name = "kuliah";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($nim, $kode_mk, $nidn, $semester) {
        $query = "INSERT INTO " . $this->table_name . " (nim, kode_mk, nidn, semester) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$nim, $kode_mk, $nidn, $semester]);
    }

    public function read() {
        $query = "SELECT k.*, m.nama as nama_mahasiswa, mk.nama_mk, d.nama_dosen 
                  FROM " . $this->table_name . " k 
                  JOIN mahasiswa m ON k.nim = m.nim 
                  JOIN matakuliah mk ON k.kode_mk = mk.kode_mk 
                  JOIN dosen d ON k.nidn = d.nidn 
                  ORDER BY k.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }

    public function getById($id) {
        $query = "SELECT k.*, m.nama as nama_mahasiswa, mk.nama_mk, d.nama_dosen 
                  FROM " . $this->table_name . " k 
                  JOIN mahasiswa m ON k.nim = m.nim 
                  JOIN matakuliah mk ON k.kode_mk = mk.kode_mk 
                  JOIN dosen d ON k.nidn = d.nidn 
                  WHERE k.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
