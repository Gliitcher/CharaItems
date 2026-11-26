<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CharaItems</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<header class="topbar">
    <a href="/" class="logo">CharaItems</a>
    <nav>
        <?php if (Session::check()): ?>
            <span class="welcome"><?= htmlspecialchars(Session::user()['username']) ?></span>
            <a href="/profile" class="btn">Профиль</a>
            <a href="/logout" class="btn btn-ghost">Выйти</a>
        <?php else: ?>
            <a href="/login">Вход</a>
            <a href="/register" class="btn">Регистрация</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
    <?= $content ?>
</main>
</body>
</html>