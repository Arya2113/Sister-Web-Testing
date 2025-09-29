<?php
/**
 * Model untuk tabel Mata Kuliah
 */

class MataKuliah {
    private $conn;
    private $table_name = "matakuliah";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($kode_mk, $nama_mk, $sks) {
        $query = "INSERT INTO " . $this->table_name . " (kode_mk, nama_mk, sks) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$kode_mk, $nama_mk, $sks]);
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY kode_mk";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($kode_mk, $nama_mk, $sks) {
        $query = "UPDATE " . $this->table_name . " SET nama_mk = ?, sks = ? WHERE kode_mk = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$nama_mk, $sks, $kode_mk]);
    }

    public function delete($kode_mk) {
        $query = "DELETE FROM " . $this->table_name . " WHERE kode_mk = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$kode_mk]);
    }

    public function getByKode($kode_mk) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE kode_mk = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$kode_mk]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
