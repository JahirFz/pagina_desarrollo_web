<?php
require_once __DIR__ . '/../../core/Vista.php';
$datos = $datos ?? [];
$pedido = $datos['pedido'] ?? [];
$detalles = $datos['detalles'] ?? [];
$baseUrl = $baseUrl ?? htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es" data-type="product" data-radius="soft" data-motion>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido confirmado | Papelería en línea</title>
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
        <div class="panel confirmacion" style="padding:0">
            <div class="confirmacion__cabecera">
                <span class="confirmacion__check" aria-hidden="true">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="m5 12 5 5L20 7"/></svg>
                </span>
                <h1>¡Listo! Tu pedido fue registrado</h1>
                <p>Guarda tu número de pedido para cualquier aclaración.</p>
                <dl class="confirmacion__datos">
                    <div><dt>Pedido</dt><dd>#<?= (int) ($pedido['id_pedido'] ?? 0) ?></dd></div>
                    <div><dt>Estado</dt><dd><?= Vista::e(ucfirst((string) ($pedido['estado'] ?? ''))) ?></dd></div>
                    <div><dt>Pago simulado</dt><dd><?= Vista::e(ucfirst((string) ($pedido['estado_pago'] ?? ''))) ?></dd></div>
                </dl>
            </div>

            <h2 class="sr-only">Artículos</h2>
            <?php foreach ($detalles as $detalle): ?>
                <div class="linea-pedido">
                    <p><?= Vista::e($detalle['nombre']) ?> <small>× <?= (int) $detalle['cantidad'] ?></small></p>
                    <p>$<?= number_format((float) $detalle['subtotal'], 2) ?></p>
                </div>
            <?php endforeach; ?>
            <div class="linea-pedido resumen__fila--total" style="margin:0">
                <p>Total</p>
                <?= Vista::precio((float) ($pedido['total'] ?? 0)) ?>
            </div>
            <div style="padding:0 24px 24px">
                <a class="boton boton--bloque btn btn--primary" href="<?= $baseUrl ?>/catalogo">Seguir comprando</a>
            </div>
        </div>
    </main>

    <?php require __DIR__ . '/../layouts/footer.php'; ?>
    <script type="module" src="<?= $baseUrl ?>/assets/design/motion/motion.js"></script>
</body>
</html>
