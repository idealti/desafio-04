<?php
require_once __DIR__ . '/../models/Task.php';
class TaskRepository{

    private mysqli $conn;

    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }

    public function create(Task $task):bool{
        $userId = $task->getUserId();
        $title = $task->getTitle();
        $description = $task->getDescription();
        $status = $task->getStatus();
        $sql = "INSERT INTO tasks (user_id, title, description, status) VALUES (?, ?, ? , ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isss", $userId, $title, $description, $status);
        return $stmt->execute();
    }

    public function updateContent(Task $task):bool{
        $title = $task->getTitle();
        $description = $task->getDescription();
        $id = $task->getId();
        $sql = "UPDATE tasks SET title = ?, description = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $title, $description, $id);
        return $stmt->execute();
    }

    public function findById(int $id): ?Task
    {
        $sql = "SELECT * FROM tasks WHERE id = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row) {
            return new Task((int)$row['id'], (int)$row['user_id'], $row['title'], $row['description'], $row['status'], $row['created_at'], $row['updated_at']);
        }
        return null;
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM tasks WHERE id = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

}
