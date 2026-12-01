<div class="profile">

    <h1>Привет, <?= htmlspecialchars($user['username']) ?>!</h1>

        <?php if ($flash): ?>
            <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
        <?php endif; ?>

    <!-- Форма лутбокса -->
    <section class="panel">
        <h2>Лутбоксы</h2>
        <p class="muted">Открывай лутбоксы, чтобы получать предметы.</p>
        <?php if (empty($lootboxes)): ?>
            <p class="muted">Лутбоксы пока не добавлены.</p>
        <?php else: ?>
            <div class="lootbox-grid">
                <?php foreach ($lootboxes as $lb): ?>
                    <div class="lootbox-card">
                        <!-- Картинки лутбоксов -->
                        <?php if ($lb['id'] == 1): ?>
                            <img src="/img/BaseBox.png" alt="Обычный сундук">
                        <?php else: ?>
                            <img src="/img/RareBox.png" alt="Редкий сундук">
                        <?php endif; ?>
                        
                        <h3><?= htmlspecialchars($lb['name']) ?></h3>
                        <p><?= htmlspecialchars($lb['description']) ?></p>
                        
                        <!-- Форма для конкретного лутбокса -->
                        <form method="post" action="/lootbox/open" class="lootbox-form">
                            <input type="hidden" name="csrf" value="<?= Session::csrf() ?>">
                            <input type="hidden" name="lootbox_id" value="<?= (int)$lb['id'] ?>">
                            <button type="submit" class="btn btn-primary">Открыть</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Инвентарь -->
    <section class="panel">
        <h2>Инвентарь</h2>
        
        <?php if (empty($items)): ?>
            <p class="muted">Ваш инвентарь пуст. Откройте лутбокс, чтобы получить первый предмет!</p>
        <?php else: ?>
             <p class="muted">Здесь все ваши пожитки.</p>
            <div class="inventory-grid">
                <?php foreach ($items as $it): ?>
                    <!-- Карточка предмета -->
                    <div class="item-card rarity-bg-<?= htmlspecialchars($it['rarity']) ?>">
                        <div class="item-header">
                            <h3 class="item-name"><?= htmlspecialchars($it['name']) ?>
                                <span class="rarity rarity-<?= htmlspecialchars($it['rarity']) ?>">
                                    <?= htmlspecialchars($rarityRu[$it['rarity']] ?? $it['rarity']) ?>
                                </span>
                            </h3>
                        </div>
                        
                        <p class="item-desc"><?= htmlspecialchars($it['description']) ?></p>
                        
                        <div class="item-footer">
                            <span class="item-price"><?= number_format((float)$it['price'], 2, '.', ' ') ?>₽</span>
                            <span class="item-qty">В наличии: <strong><?= (int)$it['quantity'] ?></strong></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Форма обмена -->
    <section class="panel">
        <h2>Обмен предметами</h2>
        <p class="muted">Передайте предмет другому игроку по его никнейму.</p>
        
        <form method="post" action="/trade/send" class="trade-form">
            <input type="hidden" name="csrf" value="<?= Session::csrf() ?>">
            
            <label>
                <span>Что передать</span>
                <select name="item_id" required>
                    <?php foreach ($items as $it): ?>
                        <option value="<?= $it['id'] ?>">
                            <?= htmlspecialchars($it['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                <span>Сколько передать</span>
                <input type="number" name="quantity" value="1" min="1" required>
            </label>

            <label>
                <span>Кому передать </span>
                <input type="text" name="to_username" placeholder="username, например Dummy" required maxlength="50">
            </label>

            <button type="submit" class="btn btn-primary">Передать</button>
        </form>
    </section>

    <!-- История обменов -->
    <section class="panel">
        <h2>История обменов</h2>
        <p class="muted">Проследите о истории передачи предметов.</p>
        <?php if (empty($trades)): ?>
            <p class="muted">Пока ни одного обмена.</p>
        <?php else: ?>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Когда</th>
                        <th>Направление</th>
                        <th>Предмет</th>
                        <th class="num">Кол-во</th>
                        <th>Пользователь</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($trades as $t): ?>
                    <?php
                        // Определяем, передал пользователь предмет или получил
                        $isOutgoing = $t['from_username'] === $user['username'];
                        $direction  = $isOutgoing ? '→ передал' : '← получил';
                        $counterpart = $isOutgoing ? $t['to_username'] : $t['from_username'];
                    ?>
                    <tr>
                        <td class="muted"><?= htmlspecialchars(date('d.m.Y H:i', strtotime($t['created_at']))) ?></td>
                        <td><?= htmlspecialchars($direction) ?></td>
                        <td><?= htmlspecialchars($t['item_name']) ?></td>
                        <td class="num"><?= (int)$t['quantity'] ?></td>
                        <td><?= htmlspecialchars($counterpart) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

</div>