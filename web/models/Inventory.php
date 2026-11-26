<?php
class Inventory {
    public static function getUserItems(int $userId): array {
        $stmt = Database::getConnection()->prepare(
            "SELECT i.id, i.name, i.description, i.price, i.rarity, ui.quantity
             FROM user_items ui JOIN items i ON i.id = ui.item_id
             WHERE ui.user_id = :u ORDER BY i.rarity DESC, i.name"
        );
        $stmt->execute([':u' => $userId]);
        return $stmt->fetchAll();
    }
    public static function addItem(int $userId, int $itemId, int $qty): void {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO user_items (user_id, item_id, quantity) VALUES (:u, :i, :q)
             ON DUPLICATE KEY UPDATE quantity = quantity + :q2'
        );
        $stmt->execute([':u' => $userId, ':i' => $itemId, ':q' => $qty, ':q2' => $qty]);
    }
}