<?php
require_once __DIR__ . '/../../core/Vista.php';
$mensaje = $mensaje ?? null;
$error = $error ?? null;
$productosCarrito = $productosCarrito ?? [];
$total = $total ?? 0;
$csrfToken = $csrfToken ?? '';
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
$piezas = array_sum(array_column($productosCarrito, 'cantidad'));
?>
<!DOCTYPE html>
<html lang="es" data-type="product" data-radius="soft" data-motion>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= $baseUrl ?>/assets/img/logo.svg" type="image/svg+xml">
    <title>Carrito | La Hoja en Blanco</title>
    <meta name="theme-color" content="#12306b">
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

    <main id="contenido" class="contenedor" data-carrito-dinamico>
        <h1 class="titulo-pagina">
            Carrito
            <?php if ($piezas > 0): ?><small>(<?= $piezas ?> <?= $piezas === 1 ? 'producto' : 'productos' ?>)</small><?php endif; ?>
        </h1>

        <?php if ($mensaje): ?>
            <p class="aviso" role="status">
                <?= Vista::e($mensaje) ?>
            </p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="mensaje-error"><?= Vista::e($error) ?></p>
        <?php elseif (empty($productosCarrito)): ?>
            <div class="estado-vacio">
                <h2>Tu carrito está vacío</h2>
                <p>Agrega cuadernos, lápices y más desde la tienda.</p>
                <a class="boton btn btn--primary" href="<?= $baseUrl ?>/catalogo">Descubrir productos</a>
            </div>
        <?php else: ?>
            <div class="compra">
                <section class="panel compra__lista" aria-labelledby="titulo-productos">
                    <h2 id="titulo-productos">Productos</h2>
                    <?php foreach ($productosCarrito as $item): ?>
                        <?php
                        $producto = $item['producto'];
                        $cantidad = (int) $item['cantidad'];
                        $existencias = (int) $producto['existencias'];
                        $idProducto = (int) $producto['id_producto'];
                        ?>
                        <article class="carrito-item">
                            <?= Vista::fotoProducto($producto, $baseUrl) ?>
                            <div class="carrito-item__info">
                                <h3><?= Vista::e($producto['nombre']) ?></h3>
                                <p class="stock<?= $existencias <= 5 ? ' stock--bajo' : '' ?>">
                                    <?= $existencias <= 5 ? '¡Últimas ' . $existencias . ' piezas!' : $existencias . ' disponibles' ?>
                                </p>
                                <div class="carrito-item__acciones">
                                    <form method="post" action="<?= $baseUrl ?>/carrito/eliminar">
                                        <input type="hidden" name="csrf_token" value="<?= Vista::e($csrfToken) ?>">
                                        <input type="hidden" name="id_producto" value="<?= $idProducto ?>">
                                        <button type="submit" class="enlace-boton">Eliminar</button>
                                    </form>
                                </div>
                            </div>
                            <div class="carrito-item__lado">
                                <div class="cantidad" role="group" aria-label="Cantidad de <?= Vista::e($producto['nombre']) ?>">
                                    <form method="post" action="<?= $baseUrl ?>/carrito/disminuir">
                                        <input type="hidden" name="csrf_token" value="<?= Vista::e($csrfToken) ?>">
                                        <input type="hidden" name="id_producto" value="<?= $idProducto ?>">
                                        <button type="submit" aria-label="Quitar uno">−</button>
                                    </form>
                                    <output aria-label="Cantidad"><?= $cantidad ?></output>
                                    <form method="post" action="<?= $baseUrl ?>/carrito/agregar">
                                        <input type="hidden" name="csrf_token" value="<?= Vista::e($csrfToken) ?>">
                                        <input type="hidden" name="id_producto" value="<?= $idProducto ?>">
                                        <button type="submit" aria-label="Agregar uno" <?= $cantidad >= $existencias ? 'disabled' : '' ?>>+</button>
                                    </form>
                                </div>
                                <?= Vista::precio((float) $item['subtotal']) ?>
                                <?php if ($cantidad > 1): ?>
                                    <p class="carrito-item__unitario">$<?= number_format((float) $producto['precio'], 2) ?> c/u</p>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>

                <aside class="panel resumen" aria-labelledby="titulo-resumen">
                    <h2 id="titulo-resumen">Resumen de compra</h2>
                    <p class="resumen__fila">
                        <span>Productos (<?= $piezas ?>)</span>
                        <span>$<?= number_format((float) $total, 2) ?></span>
                    </p>
                    <div class="resumen__fila resumen__fila--total">
                        <span>Total</span>
                        <?= Vista::precio((float) $total) ?>
                    </div>
                    <a class="boton btn btn--primary" href="<?= $baseUrl ?>/checkout">Continuar compra</a>
                    <a class="resumen__seguir link" href="<?= $baseUrl ?>/catalogo">Seguir comprando</a>
                </aside>
            </div>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/../layouts/footer.php'; ?>
    <script src="<?= $baseUrl ?>/assets/js/app.js?v=<?= @filemtime(__DIR__ . '/../../../public/assets/js/app.js') ?>" defer></script>
    <script type="module" src="<?= $baseUrl ?>/assets/design/motion/motion.js"></script>
</body>
</html>
