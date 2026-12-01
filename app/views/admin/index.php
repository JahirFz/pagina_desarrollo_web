<?php
$usuario = $usuario ?? ['nombre' => 'Administrador'];
$csrfToken = $csrfToken ?? '';
$baseUrl = $baseUrl ?? htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es" data-type="product" data-radius="soft" data-motion>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= $baseUrl ?>/assets/img/logo.svg" type="image/svg+xml">
    <title>Panel administrativo | La Hoja en Blanco</title>
    <meta name="page-type" content="product">
    <meta name="site-kind" content="other">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wdth,wght@12..96,75..100,400..700&family=Figtree:wght@400..600&display=swap">
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../../../public/assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/design/motion/motion.css">
</head>
<body>
    <?php require __DIR__ . '/../layouts/header.php'; ?>
    
    <main id="contenido" class="contenedor pagina-panel">
        <h1>Panel administrativo</h1>

        <p>
            Bienvenido,
            <?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?>.
        </p>

        <p>Desde aquí administrarás los productos y el inventario.</p>

        <form method="post" action="<?= $baseUrl ?>/logout">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
            >
            <p>
                <a href="<?= $baseUrl ?>/admin/productos">Administrar productos</a>
            </p>
            <p>
                <a href="<?= $baseUrl ?>/admin/productos/nuevo">Agregar producto</a>
            </p>
            <p>
                <a href="<?= $baseUrl ?>/admin/inventario">Administrar inventario</a>
            </p>
            <button type="submit">Cerrar sesión</button>
        </form>
    </main>
    <script type="module" src="<?= $baseUrl ?>/assets/design/motion/motion.js"></script>
</body>
</html>