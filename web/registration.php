<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/db.php';

if (current_user()) {
    header('Location: /profile.php');
    exit;
}

$errors = [];
$old = ['username' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    $old = ['username' => $username, 'email' => $email];

    if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
        $errors[] = 'Имя пользователя должно быть от 3 до 50 символов';
    }
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = 'Только буквы, цифры и подчёркивание';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный email';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Пароль должен быть не короче 8 символов';
    }
    if ($password !== $password2) {
        $errors[] = 'Пароли не совпадают';
    }

    if (!$errors) {
        $pdo = db();
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'INSERT INTO users (username, email, password_hash)
                 VALUES (:u, :e, :p)'
            );
            $stmt->execute([
                ':u' => $username,
                ':e' => $email,
                ':p' => password_hash($password, PASSWORD_BCRYPT),
            ]);
            $userId = (int)$pdo->lastInsertId();

            $gift = $pdo->query(
                "SELECT id FROM items WHERE rarity = 'common' ORDER BY id LIMIT 1"
            )->fetch();

            if ($gift) {
                $pdo->prepare(
                    'INSERT INTO user_items (user_id, item_id, quantity)
                     VALUES (:u, :i, 1)'
                )->execute([':u' => $userId, ':i' => (int)$gift['id']]);
            }

            $pdo->commit();

            login_user($userId, $username);
            header('Location: /profile.php');
            exit;
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($ex->getCode() === '23000') {
                $errors[] = 'Пользователь с таким именем или email уже существует';
            } else {
                $errors[] = 'Ошибка регистрации. Попробуйте позже.';
                error_log($ex->getMessage());
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a href="/" class="logo">Обмен предметами</a>
    <nav><a href="login.php">Вход</a></nav>
</header>

<main class="auth">
    <h1>Создать аккаунт</h1>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <label>
            Имя пользователя
            <input type="text" name="username" required minlength="3" maxlength="50"
                   value="<?= e($old['username']) ?>">
        </label>

        <label>
            Email
            <input type="email" name="email" required maxlength="255"
                   value="<?= e($old['email']) ?>">
        </label>

        <label>
            Пароль
            <input type="password" name="password" required minlength="8">
        </label>

        <label>
            Повторите пароль
            <input type="password" name="password2" required minlength="8">
        </label>

        <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
    </form>

    <p class="muted">
        Уже есть аккаунт? <a href="login.php">Войти</a>
    </p>
</main>
</body>
</html>