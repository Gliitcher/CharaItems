<?php
declare(strict_types=1);
session_start();

// Автозагрузчик классов
spl_autoload_register(function ($class) {
    $paths = ['core/', 'controllers/', 'models/', 'services/'];
    foreach ($paths as $path) {
        $file = __DIR__ . '/' . $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Инициализация роутера
$router = new Router();

// Маршруты
$router->get('/', [HomeController::class, 'index']);
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

$router->get('/profile', [ProfileController::class, 'index']);
$router->post('/lootbox/open', [LootboxController::class, 'open']);
$router->post('/trade/send', [TradeController::class, 'send']);

// Запуск
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);