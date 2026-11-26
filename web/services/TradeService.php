<?php
class TradeService {
    public function transfer(int $fromId, string $toUsername, int $itemId, int $qty): void {
        if ($qty <= 0 || $toUsername === '') throw new RuntimeException('Заполните все поля');

        $pdo = Database::getConnection();
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('SELECT id, username FROM users WHERE username = ? LIMIT 1');
            $stmt->execute([$toUsername]);
            $recipient = $stmt->fetch();
            if (!$recipient) throw new RuntimeException('Получатель не найден');
            
            $toId = (int)$recipient['id'];
            if ($toId === $fromId) throw new RuntimeException('Нельзя передать предмет самому себе');

            // Блокируем строку отправителя
            $stmt = $pdo->prepare('SELECT quantity FROM user_items WHERE user_id = ? AND item_id = ? FOR UPDATE');
            $stmt->execute([$fromId, $itemId]);
            $have = (int)($stmt->fetchColumn() ?: 0);

            if ($have < $qty) throw new RuntimeException('Недостаточно предметов');

            // Списание
            if ($have === $qty) {
                $pdo->prepare('DELETE FROM user_items WHERE user_id = ? AND item_id = ?')->execute([$fromId, $itemId]);
            } else {
                $pdo->prepare('UPDATE user_items SET quantity = quantity - ? WHERE user_id = ? AND item_id = ?')->execute([$qty, $fromId, $itemId]);
            }

            // Зачисление
            Inventory::addItem($toId, $itemId, $qty);

            // Лог
            Trade::log($fromId, $toId, $itemId, $qty);

            $pdo->commit();
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
}