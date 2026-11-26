<div class="profile">
    <?php if ($flash): ?>
        <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php endif; ?>

    <h1>Профиль: <?= htmlspecialchars($user['username']) ?></h1>

    <!-- Форма лутбокса -->
    <form method="post" action="/lootbox/open" class="inline-form">
        <input type="hidden" name="csrf" value="<?= Session::csrf() ?>">
        <select name="lootbox_id">
            <?php foreach ($lootboxes as $lb): ?>
                <option value="<?= $lb['id'] ?>"><?= htmlspecialchars($lb['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Открыть</button>
    </form>

    <!-- Форма обмена -->
    <form method="post" action="/trade/send" class="trade-form">
        <input type="hidden" name="csrf" value="<?= Session::csrf() ?>">
        <select name="item_id">
            <?php foreach ($items as $it): ?>
                <option value="<?= $it['id'] ?>"><?= htmlspecialchars($it['name']) ?> (x<?= $it['quantity'] ?>)</option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="quantity" value="1" min="1">
        <input type="text" name="to_username" placeholder="Username получателя" required>
        <button type="submit" class="btn">Передать</button>
    </form>

</div>