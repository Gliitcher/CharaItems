<?php
class LootboxService {
    public function open(int $userId, int $lootboxId): string {
        $drops = Lootbox::getDrops($lootboxId);
        if (!$drops) throw new RuntimeException('Лутбокс пуст или не существует');

        $total = array_sum(array_column($drops, 'weight'));
        $roll = random_int(1, $total);
        $acc = 0;
        $chosenItemId = (int)$drops[0]['item_id'];

        foreach ($drops as $d) {
            $acc += (int)$d['weight'];
            if ($roll <= $acc) {
                $chosenItemId = (int)$d['item_id'];
                break;
            }
        }

        $pdo = Database::getConnection();
        try {
            $pdo->beginTransaction();
            Inventory::addItem($userId, $chosenItemId, 1);
            
            $stmt = $pdo->prepare('SELECT name, rarity FROM items WHERE id = ?');
            $stmt->execute([$chosenItemId]);
            $info = $stmt->fetch();
            
            $pdo->commit();
            return "Выпал предмет: {$info['name']} ({$info['rarity']})";
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
}