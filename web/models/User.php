<?php
class User {
    public static function create(string $username, string $email, string $hash): int {
        $stmt = Database::getConnection()->prepare('INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$username, $email, $hash]);
        return (int)Database::getConnection()->lastInsertId();
    }
    public static function findByLogin(string $login): ?array {
        $stmt = Database::getConnection()->prepare('SELECT * FROM users WHERE username = :l1 OR email = :l2 LIMIT 1');
        $stmt->execute([':l1' => $login, ':l2' => $login]);
        return $stmt->fetch() ?: null;
    }
    public static function findById(int $id): ?array {
        $stmt = Database::getConnection()->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
}