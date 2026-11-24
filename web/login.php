<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/db.php';

if (current_user()) {
    header('Location: /profile.php');
    exit;
}

$error = '';
$oldLogin = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $oldLogin = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($oldLogin === '' || $password === '') {
        $error = 'Заполните все поля';
    } else {
        $stmt = db()->prepare(
            'SELECT id, username, password_hash
             FROM users
             WHERE username = :l OR email = :l
             LIMIT 1'
        );
        $stmt->execute([':l' => $oldLogin]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            login_user((int)$user['id'], $user['username']);
            header('Location: /profile.php');
            exit;
        }
        $error = 'Неверное имя пользователя или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a href="/" class="logo">Обмен предметами</a>
    <nav><a href="registration.php">Регистрация</a></nav>
</header>

<main class="auth">
    <h1>Вход</h1>

    <?php if ($error): ?>
        <ul class="errors"><li><?= e($error) ?></li></ul>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <label>
            Имя или Email
            <input type="text" name="login" required value="<?= e($oldLogin) ?>">
        </label>

        <label>
            Пароль
            <input type="password" name="password" required>
        </label>

        <button type="submit" class="btn btn-primary">Войти</button>
    </form>

    <p class="muted">
        Нет аккаунта? <a href="registration.php">Зарегистрироваться</a>
    </p>
</main>
</body>
</html>