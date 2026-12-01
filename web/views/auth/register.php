<div class="auth">
    <h1>Создать аккаунт</h1>

    <!-- Вывод ошибки, если она передана из контроллера -->
    <?php if (!empty($error)): ?>
        <ul class="errors"><li><?= htmlspecialchars($error) ?></li></ul>
    <?php endif; ?>

    <!-- Форма отправляется на роут /register (POST) -->
    <form method="post" action="/register">
        <input type="hidden" name="csrf" value="<?= Session::csrf() ?>">

        <label>
            Имя пользователя
            <input type="text" name="username" required minlength="3" maxlength="50">
        </label>

        <label>
            Email
            <input type="email" name="email" required maxlength="255">
        </label>

        <label>
            Пароль (от 8 символов)
            <input type="password" name="password" required minlength="8">
        </label>

        <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
    </form>

    <p class="muted">
        Уже есть аккаунт? <a href="/login">Войти</a>
    </p>
</div>