<?php
class Database {
    private $host = "localhost";
    private $db_name = "fire_hoses";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                $this->username, 
                $this->password
            );
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            // Если базы нет, создаем SQLite
            $this->conn = new PDO("sqlite:fire_hoses.db");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->createTables();
        }
        return $this->conn;
    }

    private function createTables() {
        $sql = "CREATE TABLE IF NOT EXISTS fire_hoses (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            hose_number TEXT NOT NULL UNIQUE,
            location TEXT NOT NULL,
            length INTEGER NOT NULL,
            diameter INTEGER NOT NULL,
            status TEXT DEFAULT 'active',
            inspection_date DATE,
            next_inspection DATE,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";
        
        $this->conn->exec($sql);
        
        // Добавляем тестовые данные
        $this->addTestData();
    }

    private function addTestData() {
        $testData = [
            ['РК-2024-001', 'АЦ-1, отсек правый', 20, 77, 'active', '2024-01-10', '2025-01-10'],
            ['РК-2024-002', 'АЦ-2, отсек левый', 15, 51, 'active', '2024-02-15', '2025-02-15'],
            ['РК-2024-003', 'Склад, стеллаж 3', 25, 77, 'repair', '2024-03-01', '2025-03-01'],
            ['РК-2023-045', 'АЦ-1, отсек задний', 15, 66, 'active', '2024-01-20', '2025-01-20']
        ];

        foreach($testData as $data) {
            $sql = "INSERT OR IGNORE INTO fire_hoses 
                    (hose_number, location, length, diameter, status, inspection_date, next_inspection) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($data);
        }
    }
}
?>