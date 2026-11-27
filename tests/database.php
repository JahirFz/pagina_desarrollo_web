<?php
// CLI helper: all writes are restricted to disposable test databases.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
$input = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR);
$name = $input['database'];
if (!preg_match('/^papeleria_test_[a-f0-9]{16}$/D', $name)) {
    throw new RuntimeException('Invalid test database name');
}
$config = require __DIR__ . '/../app/config/database.php';
$db = new PDO('mysql:host=' . $config['host'] . ';charset=utf8mb4', $config['username'], $config['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
if ($input['action'] === 'drop') {
    $db->exec("DROP DATABASE `$name`");
    exit;
}
if ($input['action'] === 'init') {
    $db->exec("CREATE DATABASE `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $db->exec("USE `$name`");
    $schema = file_get_contents(__DIR__ . '/../database/papeleria_db.sql');
    // Import structure only; never copy real accounts or orders.
    $schema = preg_replace('/INSERT INTO .*?;\s*/s', '', $schema);
    $db->exec($schema);
    $db->exec("INSERT INTO roles (id_rol,nombre) VALUES (1,'cliente'),(2,'administrador')");
    $db->exec("INSERT INTO categorias (id_categoria,nombre) VALUES (1,'Pruebas')");
    $stmt = $db->prepare('INSERT INTO usuarios (id_rol,nombre,correo,password_hash) VALUES (2,?,?,?)');
    $stmt->execute(['Admin Prueba', 'admin@example.test', password_hash($input['password'], PASSWORD_DEFAULT)]);
    echo json_encode(['ready' => true]);
    exit;
}
$db->exec("USE `$name`");
$stmt = $db->prepare($input['sql']);
$stmt->execute($input['params'] ?? []);
echo json_encode($stmt->columnCount() ? $stmt->fetchAll() : ['affected' => $stmt->rowCount()]);
