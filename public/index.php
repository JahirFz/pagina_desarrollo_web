<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/CatalogoController.php';
require_once __DIR__ . '/../app/controllers/CarritoController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/CheckoutController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AdminProductoController.php';
require_once __DIR__ . '/../app/controllers/AdminInventarioController.php';

$router = new Router();

require __DIR__ . '/../routes/web.php';

$basePath = rtrim(
    str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')),
    '/'
);

if ($basePath === '.' || $basePath === '/') {
    $basePath = '';
}

if (!defined('BASE_URL')) {
    define('BASE_URL', $basePath);
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode($path);

if ($basePath !== '' && strpos($path, $basePath) === 0) {
    $path = substr($path, strlen($basePath));
}

if ($path === '') {
    $path = '/';
}

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);