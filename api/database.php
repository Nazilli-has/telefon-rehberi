<?php
// api/database.php - Veritabanı bağlantısı
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/config.php';

class Database {
    private $conn;
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $name = DB_NAME;

    public function connect() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->name);
        
        if ($this->conn->connect_error) {
            die(json_encode(['success' => false, 'message' => 'Veritabanı bağlantısı başarısız: ' . $this->conn->connect_error]));
        }
        
        $this->conn->set_charset('utf8mb4');
        return $this->conn;
    }

    public function getConnection() {
        if (!$this->conn) {
            $this->connect();
        }
        return $this->conn;
    }

    public function close() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

$db = new Database();
?>