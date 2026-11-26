<?php
class Trade {
    public static function getUserHistory(int $userId, int $limit = 15): array {
        $stmt = Database::getConnection()->prepare(
            'SELECT t.quantity, t.created_at, i.name AS item_name, fu.username AS from_username, tu.username AS to_username
             FROM trades t JOIN items i ON i.id = t.item_id
             JOIN users fu ON fu.id = t.from_user_id JOIN users tu ON tu.id = t.to_user_id
             WHERE t.from_user_id = :u1 OR t.to_user_id = :u2
             ORDER BY t.created_at DESC LIMIT ' . (int)$limit
        );
        $stmt->execute([':u1' => $userId, ':u2' => $userId]);
        return $stmt->fetchAll();
    }
    public static function log(int $fromId, int $toId, int $itemId, int $qty): void {
        $stmt = Database::getConnection()->prepare('INSERT INTO trades (from_user_id, to_user_id, item_id, quantity) VALUES (?, ?, ?, ?)');
        $stmt->execute([$fromId, $toId, $itemId, $qty]);
    }
}