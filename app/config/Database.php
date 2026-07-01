<?php

class Database
{
    private $host = 'db';
    private $db_user = 'dev';
    private $db_password = 'dev';
    private $db_name = 'dev';

    private $conn;

    public function connect()
    {
        if ($this->conn === null) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            $this->conn = new mysqli(
                $this->host,
                $this->db_user,
                $this->db_password,
                $this->db_name
            );

            $this->conn->set_charset('utf8mb4');
        }

        return $this->conn;
    }
}
