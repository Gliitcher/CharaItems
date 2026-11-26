<div class="auth">
    <h1>Вход</h1>
    <?php if (isset($error)): ?><ul class="errors"><li><?= htmlspecialchars($error) ?></li></ul><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= Session::csrf() ?>">
        <label>Имя или Email <input type="text" name="login" required></label>
        <label>Пароль <input type="password" name="password" required></label>
        <button type="submit" class="btn btn-primary">Войти</button>
    </form>
</div>