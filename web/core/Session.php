<?php
class Session {
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function check(): bool { return isset($_SESSION['user']); }
    public static function login(int $id, string $username): void {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $id, 'username' => $username];
    }
    public static function logout(): void {
        session_destroy();
    }
    public static function csrf(): string {
        if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf'];
    }
    public static function verifyCsrf(): void {
        $token = $_POST['csrf'] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(403); exit('CSRF token mismatch');
        }
    }
    public static function flash(string $type, string $msg): void { $_SESSION['flash'] = compact('type', 'msg'); }
    public static function getFlash(): ?array {
        $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
    }
}