<?php

class Task
{
    private $conn;
    private $table = "tasks";
    public $id;
    public $task;
    public $is_completed;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function create()
    {
        $query = "INSERT INTO " . $this->table . " (task) VALUES (?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $this->task);
        return $stmt->execute();
    }

    public function delete(int $id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAll()
    {
        $query = "SELECT id, task, is_completed FROM " . $this->table . " ORDER BY id DESC";
        $result = $this->conn->query($query);

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function complete(int $id)
    {
        $query = "UPDATE " . $this->table . " SET is_completed = 1 WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function uncomplete(int $id)
    {
        $query = "UPDATE " . $this->table . " SET is_completed = 0 WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
