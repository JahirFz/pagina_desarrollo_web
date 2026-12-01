<?php
$productos = $productos ?? [];
$error = $error ?? null;
$mensaje = $mensaje ?? null;
$csrfToken = $csrfToken ?? '';
$baseUrl = $baseUrl ?? htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es" data-type="product" data-radius="soft" data-motion>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= $baseUrl ?>/assets/img/logo.svg" type="image/svg+xml">
    <title>Inventario | La Hoja en Blanco</title>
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
    
    <main id="contenido" class="contenedor">
        <h1>Administrar inventario</h1>

        <p><a href="<?= $baseUrl ?>/admin">Volver al panel</a></p>

        <?php if ($mensaje): ?>
            <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="mensaje-error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php elseif (empty($productos)): ?>
            <p class="estado-vacio">No hay productos registrados.</p>
        <?php else: ?>
            <section class="grid-productos">
                <?php foreach ($productos as $producto): ?>
                    <article class="tarjeta-producto">
                        <h2><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p>Existencias actuales: <?= (int) $producto['existencias'] ?></p>

                        <form method="post" action="<?= $baseUrl ?>/admin/inventario/agregar">
                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                            >
                            <input
                                type="hidden"
                                name="id_producto"
                                value="<?= (int) $producto['id_producto'] ?>"
                            >

                            <label for="cantidad-<?= (int) $producto['id_producto'] ?>">
                                Unidades que se agregarán
                            </label>
                            <input
                                id="cantidad-<?= (int) $producto['id_producto'] ?>"
                                name="cantidad"
                                type="number"
                                min="1"
                                step="1"
                                required
                            >

                            <button type="submit">Agregar existencias</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
    <script type="module" src="<?= $baseUrl ?>/assets/design/motion/motion.js"></script>
</body>
</html>