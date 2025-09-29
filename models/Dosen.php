<?php
/**
 * Model untuk tabel Dosen
 */

class Dosen {
    private $conn;
    private $table_name = "dosen";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($nidn, $nama_dosen, $fakultas) {
        $query = "INSERT INTO " . $this->table_name . " (nidn, nama_dosen, fakultas) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$nidn, $nama_dosen, $fakultas]);
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY nidn";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($nidn, $nama_dosen, $fakultas) {
        $query = "UPDATE " . $this->table_name . " SET nama_dosen = ?, fakultas = ? WHERE nidn = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$nama_dosen, $fakultas, $nidn]);
    }

    public function delete($nidn) {
        $query = "DELETE FROM " . $this->table_name . " WHERE nidn = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$nidn]);
    }

    public function getByNidn($nidn) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE nidn = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$nidn]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
