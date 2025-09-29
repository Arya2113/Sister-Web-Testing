<?php
/**
 * Model untuk tabel Mahasiswa
 */

class Mahasiswa {
    private $conn;
    private $table_name = "mahasiswa";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($nim, $nama, $jurusan) {
        $query = "INSERT INTO " . $this->table_name . " (nim, nama, jurusan) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$nim, $nama, $jurusan]);
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY nim";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($nim, $nama, $jurusan) {
        $query = "UPDATE " . $this->table_name . " SET nama = ?, jurusan = ? WHERE nim = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$nama, $jurusan, $nim]);
    }

    public function delete($nim) {
        $query = "DELETE FROM " . $this->table_name . " WHERE nim = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$nim]);
    }

    public function getByNim($nim) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE nim = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$nim]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
