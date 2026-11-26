<?php
class View {
    public static function render(string $template, array $data = []): void {
        extract($data);
        ob_start();
        require __DIR__ . "/../views/{$template}.php";
        $content = ob_get_clean();
        require __DIR__ . "/../views/layout.php";
    }
}