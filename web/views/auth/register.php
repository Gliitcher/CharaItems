<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/db.php';

require_auth();
$sessionUser = current_user();

$stmt = db()->prepare(
    'SELECT id, username, email, created_at FROM users WHERE id = :id'
);
$stmt->execute([':id' => $sessionUser['id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: /login.php');
    exit;
}

// Инвентарь
$stmt = db()->prepare(
    "SELECT i.id, i.name, i.description, i.price, i.rarity, ui.quantity
     FROM user_items ui
     JOIN items i ON i.id = ui.item_id
     WHERE ui.user_id = :u
     ORDER BY
        CASE i.rarity
            WHEN 'legendary' THEN 1
            WHEN 'epic'      THEN 2
            WHEN 'rare'      THEN 3
            WHEN 'uncommon'  THEN 4
            ELSE 5
        END,
        i.name"
);
$stmt->execute([':u' => $user['id']]);
$items = $stmt->fetchAll();

// Доступные лутбоксы
$lootboxes = db()->query(
    'SELECT id, name, description, price FROM lootboxes ORDER BY price'
)->fetchAll();

// История обменов
$stmt = db()->prepare(
    'SELECT t.quantity, t.created_at,
            i.name AS item_name,
            fu.username AS from_username,
            tu.username AS to_username
     FROM trades t
     JOIN items i ON i.id = t.item_id
     JOIN users fu ON fu.id = t.from_user_id
     JOIN users tu ON tu.id = t.to_user_id
     WHERE t.from_user_id = :u1 OR t.to_user_id = :u2
     ORDER BY t.created_at DESC
     LIMIT 15'
);
$stmt->execute([':u1' => $user['id'], ':u2' => $user['id']]);
$trades = $stmt->fetchAll();

$rarityRu = [
    'common' => 'Обычный',
    'uncommon' => 'Необычный',
    'rare' => 'Редкий',
    'epic' => 'Эпический',
    'legendary' => 'Легендарный',
];

$totalValue = 0.0;
foreach ($items as $it) {
    $totalValue += (float)$it['price'] * (int)$it['quantity'];
}

$flash = flash_get();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CharaItems - Профиль</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a href="/" class="logo">CharaItems</a>
    <nav>
        <span class="welcome"><?= e($user['username']) ?></span>
        <a href="logout.php" class="btn btn-ghost">Выйти</a>
    </nav>
</header>

<main class="profile">

    <?php if ($flash): ?>
        <div class="flash flash-<?= e($flash['type']) ?>">
            <?= e($flash['msg']) ?>
        </div>
    <?php endif; ?>

    <section class="profile-card">
        <h1><?= e($user['username']) ?></h1>
        <p class="muted"><?= e($user['email']) ?></p>
        <p class="muted">С нами с <?= e(date('d.m.Y', strtotime($user['created_at']))) ?></p>
    </section>

    <section class="stats">
        <div class="card">
            <h3>Предметов в инвентаре</h3>
            <p class="big"><?= (int)array_sum(array_column($items, 'quantity')) ?></p>
        </div>
        <div class="card">
            <h3>Уникальных предметов</h3>
            <p class="big"><?= count($items) ?></p>
        </div>
        <div class="card">
            <h3>Общая стоимость</h3>
            <p class="big"><?= number_format($totalValue, 2, '.', ' ') ?> ₡</p>
        </div>
    </section>

    <!-- Лутбоксы -->
    <section class="panel">
        <h2>Открыть лутбокс</h2>
        <?php if (!$lootboxes): ?>
            <p class="muted">Лутбоксы пока не добавлены.</p>
        <?php else: ?>
            <form method="post" action="open_lootbox.php" class="inline-form">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <select name="lootbox_id" required>
                    <?php foreach ($lootboxes as $lb): ?>
                        <option value="<?= (int)$lb['id'] ?>">
                            <?= e($lb['name']) ?> — <?= e($lb['description']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">Открыть</button>
            </form>
        <?php endif; ?>
    </section>

    <!-- Передача предмета -->
    <section class="panel">
        <h2>Передать предмет другому игроку</h2>
        <?php if (!$items): ?>
            <p class="muted">В инвентаре нет предметов для передачи.</p>
        <?php else: ?>
            <form method="post" action="trade.php" class="trade-form">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

                <label>
                    Предмет
                    <select name="item_id" required>
                        <?php foreach ($items as $it): ?>
                            <option value="<?= (int)$it['id'] ?>">
                                <?= e($it['name']) ?> (×<?= (int)$it['quantity'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>
                    Количество
                    <input type="number" name="quantity" value="1" min="1" required>
                </label>

                <label>
                    Username получателя
                    <input type="text" name="to_username" required maxlength="50"
                           placeholder="например, player2">
                </label>

                <button type="submit" class="btn btn-primary">Передать</button>
            </form>
            <p class="muted small">
                Операция атомарна: предмет списывается у вас и зачисляется получателю
                в одной транзакции БД.
            </p>
        <?php endif; ?>
    </section>

    <!-- Инвентарь -->
    <section class="panel">
        <h2>Инвентарь</h2>
        <?php if (!$items): ?>
            <p class="muted">Инвентарь пуст.</p>
        <?php else: ?>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Редкость</th>
                        <th>Описание</th>
                        <th class="num">Цена</th>
                        <th class="num">Кол-во</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $it): ?>
                    <tr>
                        <td><?= e($it['name']) ?></td>
                        <td>
                            <span class="rarity rarity-<?= e($it['rarity']) ?>">
                                <?= e($rarityRu[$it['rarity']] ?? $it['rarity']) ?>
                            </span>
                        </td>
                        <td class="muted"><?= e($it['description']) ?></td>
                        <td class="num"><?= number_format((float)$it['price'], 2, '.', ' ') ?> ₡</td>
                        <td class="num">×<?= (int)$it['quantity'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <!-- История обмена -->
    <section class="panel">
        <h2>Последние обмены</h2>
        <?php if (!$trades): ?>
            <p class="muted">Пока ни одного обмена.</p>
        <?php else: ?>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Когда</th>
                        <th>Направление</th>
                        <th>Предмет</th>
                        <th class="num">Кол-во</th>
                        <th>Контрагент</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($trades as $t): ?>
                    <?php
                        $isOutgoing = $t['from_username'] === $user['username'];
                        $direction  = $isOutgoing ? '→ передал' : '← получил';
                        $counterpart = $isOutgoing ? $t['to_username'] : $t['from_username'];
                    ?>
                    <tr>
                        <td class="muted"><?= e(date('d.m.Y H:i', strtotime($t['created_at']))) ?></td>
                        <td><?= e($direction) ?></td>
                        <td><?= e($t['item_name']) ?></td>
                        <td class="num">×<?= (int)$t['quantity'] ?></td>
                        <td><?= e($counterpart) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

</main>
</body>
</html>