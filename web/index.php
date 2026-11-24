<?php
require __DIR__ . '/includes/auth.php';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Обмен предметами</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a href="/" class="logo">Обмен предметами</a>
    <nav>
        <?php if ($user): ?>
            <span class="welcome"><?= e($user['username']) ?></span>
            <a href="profile.php" class="btn">Профиль</a>
            <a href="logout.php" class="btn btn-ghost">Выйти</a>
        <?php else: ?>
            <a href="login.php">Вход</a>
            <a href="registration.php" class="btn">Регистрация</a>
        <?php endif; ?>
    </nav>
</header>

<main class="hero">
    <h1>Обменивай предметы с другими игроками</h1>
    <div class="actions">
        <?php if ($user): ?>
            <a href="profile.php" class="btn btn-primary">Открыть профиль</a>
        <?php else: ?>
            <a href="registration.php" class="btn btn-primary">Создать аккаунт</a>
            <a href="login.php" class="btn btn-ghost">У меня есть аккаунт</a>
        <?php endif; ?>
    </div>
</main>

<footer class="footer">
    
</footer>
</body>
</html>