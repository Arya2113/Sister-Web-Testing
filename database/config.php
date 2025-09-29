<?php
/**
 * Database Configuration
 * Konfigurasi koneksi database untuk sistem perkuliahan
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'perkuliahan_db';
    private $username = 'root';
    private $password = '';
    private $conn;

    /**
     * Membuat koneksi database menggunakan PDO
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
}
?>
