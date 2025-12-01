<?php

// Nah ini buat db nya, nanti tinggal ganti aja yaa info dibawahnya
class Database {
    private $host = "localhost";
    private $db = "nama_database";
    private $user = "root";
    private $pass = "";

    public $conn;

    public function connect() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db}",
                $this->user,
                $this->pass
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            die("Database error: " . $e->getMessage());
        }

        return $this->conn;
    }
}
