<?php
require_once "Database.php";

class DatabaseInitializer
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function initialize()
    {
        $sql = "CREATE TABLE IF NOT EXISTS tasks (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            task VARCHAR(255) NOT NULL,
            is_completed TINYINT(1) NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";

        return $this->conn->query($sql);
    }
}
