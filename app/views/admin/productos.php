<?php
$productos = $productos ?? [];
$csrfToken = $csrfToken ?? '';
$mensaje = $mensaje ?? null;
$error = $error ?? null;
$baseUrl = $baseUrl ?? htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es" data-type="product" data-radius="soft" data-motion>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= $baseUrl ?>/assets/img/logo.svg" type="image/svg+xml">
    <title>Administrar productos | La Hoja en Blanco</title>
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
        <h1>Administrar productos</h1>

        <p><a href="<?= $baseUrl ?>/admin">Volver al panel</a></p>

        <?php if ($error): ?>
            <p class="mensaje-error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php elseif (empty($productos)): ?>
            <p class="estado-vacio">Todavía no hay productos registrados.</p>
        <?php else: ?>
            <section class="grid-productos">
                <?php foreach ($productos as $producto): ?>
                    <article class="tarjeta-producto">
                        <h2><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p>
                            Categoría:
                            <?= htmlspecialchars($producto['categoria'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <p>Precio: $<?= number_format((float) $producto['precio'], 2) ?></p>
                        <p>Existencias: <?= (int) $producto['existencias'] ?></p>
                        <p>
                            Estado:
                            <?= (int) $producto['activo'] === 1 ? 'Activo' : 'Desactivado' ?>
                        </p>

                        <p>
                            <a href="<?= $baseUrl ?>/admin/productos/editar?id=<?= (int) $producto['id_producto'] ?>">
                                Editar
                            </a>
                        </p>

                        <form method="post" action="<?= $baseUrl ?>/admin/productos/estado">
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
                            <input
                                type="hidden"
                                name="activo"
                                value="<?= (int) $producto['activo'] === 1 ? '0' : '1' ?>"
                            >
                            <button type="submit">
                                <?= (int) $producto['activo'] === 1 ? 'Desactivar' : 'Activar' ?>
                            </button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
    <script type="module" src="<?= $baseUrl ?>/assets/design/motion/motion.js"></script>
</body>
</html>