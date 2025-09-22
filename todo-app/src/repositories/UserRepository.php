<?php
require_once __DIR__ . '/../models/User.php';
class UserRepository {
    private mysqli $conn;
    public function __construct(mysqli $connection) {
        $this->conn = $connection;
    }

    public function save(User $user): bool {
        $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;
        $name = $user->getName();
        $email = $user->getEmail();
        $password = $user->getPassword();
        $stmt->bind_param('sss', $name, $email, $password);
        return $stmt->execute();
    }

    public function findByEmail(string $email): ?User {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return null;
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return new User((int)$row['id'], $row['name'], $row['email'], $row['password'], $row['created_at']);
        }
        return null;
    }
}