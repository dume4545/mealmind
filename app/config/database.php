<?php

class Database {
    private string $host = "localhost";
    private string $db_name = "mealmind";
    private string $username = "root";
    private string $password = "";

    public ?PDO $conn = null; // ✅ nullable

    public function connect(): PDO {

        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=UTF8",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            die("Database Connection Error: " . $e->getMessage());
        }

        return $this->conn;
    }
}
