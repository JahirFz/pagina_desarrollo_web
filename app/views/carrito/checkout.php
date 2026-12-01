<?php
require_once __DIR__ . '/../../core/Vista.php';
$error = $error ?? null;
$items = $items ?? [];
$total = $total ?? 0;
$usuario = $usuario ?? ['nombre' => ''];
$csrfToken = $csrfToken ?? '';
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
$piezas = array_sum(array_column($items, 'cantidad'));
$inicial = mb_strtoupper(mb_substr(trim((string) $usuario['nombre']), 0, 1, 'UTF-8'), 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es" data-type="product" data-radius="soft" data-motion>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= $baseUrl ?>/assets/img/logo.svg" type="image/svg+xml">
    <title>Confirmar pedido | La Hoja en Blanco</title>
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

    <main id="contenido" class="contenedor">
        <nav class="migas" aria-label="Ruta de navegación">
            <a href="<?= $baseUrl ?>/carrito">Carrito</a><span aria-hidden="true">›</span><span>Confirmar pedido</span>
        </nav>
        <h1>Revisa y confirma tu pedido</h1>

        <?php if ($error): ?>
            <p class="mensaje-error"><?= Vista::e($error) ?></p>
        <?php endif; ?>

        <?php if (empty($items)): ?>
            <p class="estado-vacio">No hay artículos disponibles para confirmar.</p>
            <p><a href="<?= $baseUrl ?>/carrito">Volver al carrito</a></p>
        <?php else: ?>
            <div class="compra">
                <section class="panel compra__lista" aria-labelledby="titulo-pedido">
                    <div class="cliente">
                        <span class="cliente__avatar" aria-hidden="true"><?= Vista::e($inicial) ?></span>
                        <p>Comprando como <strong><?= Vista::e($usuario['nombre']) ?></strong></p>
                    </div>
                    <h2 id="titulo-pedido">Productos del pedido</h2>
                    <?php foreach ($items as $item): ?>
                        <article class="carrito-item">
                            <?= Vista::fotoProducto($item['producto'], $baseUrl) ?>
                            <div class="carrito-item__info">
                                <h3><?= Vista::e($item['producto']['nombre']) ?></h3>
                                <p class="carrito-item__unitario">Cantidad: <?= (int) $item['cantidad'] ?> · $<?= number_format((float) $item['producto']['precio'], 2) ?> c/u</p>
                            </div>
                            <div class="carrito-item__lado">
                                <?= Vista::precio((float) $item['subtotal']) ?>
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
                    <form method="post" action="<?= $baseUrl ?>/checkout/confirmar" data-confirmar-pedido>
                        <input type="hidden" name="csrf_token" value="<?= Vista::e($csrfToken) ?>">
                        <button type="submit" class="btn btn--primary"<?= $error ? ' disabled' : '' ?>>Confirmar pedido</button>
                    </form>
                    <a class="resumen__seguir link" href="<?= $baseUrl ?>/carrito">Volver al carrito</a>
                </aside>
            </div>
        <?php endif; ?>
    </main>

    <div class="compra-overlay" data-compra-overlay hidden>
        <div class="compra-overlay__caja" role="status" aria-live="assertive">
            <svg class="compra-anim" viewBox="0 0 80 80" width="104" height="104" aria-hidden="true" focusable="false">
                <circle class="compra-anim__pista" cx="40" cy="40" r="34"/>
                <circle class="compra-anim__fondo" cx="40" cy="40" r="34"/>
                <circle class="compra-anim__rueda" cx="40" cy="40" r="34"/>
                <path class="compra-anim__check" d="M26 41.5l9.5 9.5L55 31.5"/>
            </svg>
            <p class="compra-overlay__texto" data-compra-texto>Procesando tu pedido…</p>
        </div>
    </div>

    <?php require __DIR__ . '/../layouts/footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="<?= $baseUrl ?>/assets/js/compra.js?v=<?= @filemtime(__DIR__ . '/../../../public/assets/js/compra.js') ?>" defer></script>
    <script type="module" src="<?= $baseUrl ?>/assets/design/motion/motion.js"></script>
</body>
</html>
