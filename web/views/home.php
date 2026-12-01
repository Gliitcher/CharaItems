<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CharaItems</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="hero">
    <section class="panel">
        <h1>CharaItems</h1>
        <h2>Обменивайся предметами с другими игроками</h2>
    </section>
    <div class="actions">
        <?php if ($user): ?>
            <a href="profile" class="btn btn-primary">Открыть профиль</a>
        <?php else: ?>
            <a href="register" class="btn btn-primary">Создать аккаунт</a>
            <a href="login" class="btn btn-ghost">У меня есть аккаунт</a>
        <?php endif; ?>
    </div>
</main>
</body>
</html>