<?php
class Lootbox {
    public static function getAll(): array {
        return Database::getConnection()->query('SELECT * FROM lootboxes ORDER BY price')->fetchAll();
    }
    public static function getDrops(int $lootboxId): array {
        $stmt = Database::getConnection()->prepare('SELECT item_id, weight FROM lootbox_drops WHERE lootbox_id = ?');
        $stmt->execute([$lootboxId]);
        return $stmt->fetchAll();
    }
}