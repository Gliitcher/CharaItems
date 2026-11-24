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

$stmt = db()->prepare(
    "SELECT i.id, i.name, i.description, i.price, i.rarity, ui.quantity
     FROM user_items ui
     JOIN items i ON i.id = ui.item_id
     WHERE ui.user_id = :u
     ORDER BY
        CASE i.rarity
            WHEN 'legendary' THEN 1
            WHEN 'epic' THEN 2
            WHEN 'rare' THEN 3
            WHEN 'uncommon' THEN 4
            ELSE 5
        END,
        i.name"
);
$stmt->execute([':u' => $user['id']]);
$items = $stmt->fetchAll();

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
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Профиль</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a href="/" class="logo">Обмен предметами</a>
    <nav>
        <span class="welcome"><?= e($user['username']) ?></span>
        <a href="logout.php" class="btn btn-ghost">Выйти</a>
    </nav>
</header>

<main class="profile">
    <section class="profile-card">
        <h1><?= e($user['username']) ?></h1>
        <p class="muted"><?= e($user['email']) ?></p>
        <p class="muted">
            С нами с <?= e(date('d.m.Y', strtotime($user['created_at']))) ?>
        </p>
    </section>

    <section class="stats">
        <div class="card">
            <h3>Предметов в инвентаре</h3>
            <p class="big"><?= (int)array_sum(array_column($items, 'quantity')) ?></p>
        </div>
        <div class="card">
            <h3>Уникальных позиций</h3>
            <p class="big"><?= count($items) ?></p>
        </div>
        <div class="card">
            <h3>Общая стоимость</h3>
            <p class="big"><?= number_format($totalValue, 2, '.', ' ') ?> ₡</p>
        </div>
    </section>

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
</main>
</body>
</html>