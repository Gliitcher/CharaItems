<?php
class AuthController {
    public function loginForm(): void { View::render('auth/login'); }

    public function login(): void {
        Session::verifyCsrf();
        $user = User::findByLogin(trim($_POST['login'] ?? ''));
        if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
            Session::login((int)$user['id'], $user['username']);
            header('Location: /profile'); exit;
        }
        View::render('auth/login', ['error' => 'Неверный логин или пароль']);
    }

    public function registerForm(): void { View::render('auth/register'); }

    public function register(): void {
        Session::verifyCsrf();
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (strlen($username) < 3 || strlen($password) < 8) {
            View::render('auth/register', ['error' => 'Логин от 3 символов, пароль от 8']);
            return;
        }

        try {
            $id = User::create($username, $email, password_hash($password, PASSWORD_BCRYPT));
            Session::login($id, $username);
            header('Location: /profile'); exit;
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000' ? 'Логин или Email уже заняты' : 'Ошибка БД';
            View::render('auth/register', ['error' => $error]);
        }
    }

    public function logout(): void {
        Session::logout();
        header('Location: /'); exit;
    }
}