<?php
$datos = $datos ?? [];
$pedido = $datos['pedido'] ?? [];
$detalles = $datos['detalles'] ?? [];
$baseUrl = $baseUrl ?? htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido confirmado | Papelería</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
</head>
<body>

    <?php require __DIR__ . '/../layouts/header.php'; ?>

    <main id="contenido" class="contenedor">
        <h1>Pedido realizado correctamente</h1>

        <p>Número de pedido: <?= (int) $pedido['id_pedido'] ?></p>
        <p>Estado: <?= htmlspecialchars($pedido['estado'], ENT_QUOTES, 'UTF-8') ?></p>
        <p>Pago simulado: <?= htmlspecialchars($pedido['estado_pago'], ENT_QUOTES, 'UTF-8') ?></p>

        <h2>Artículos</h2>

        <?php foreach ($detalles as $detalle): ?>
            <article class="tarjeta-producto">
                <h3><?= htmlspecialchars($detalle['nombre'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p>Cantidad: <?= (int) $detalle['cantidad'] ?></p>
                <p>Subtotal: $<?= number_format((float) $detalle['subtotal'], 2) ?></p>
            </article>
        <?php endforeach; ?>

        <h2>Total: $<?= number_format((float) $pedido['total'], 2) ?></h2>
        <a href="<?= $baseUrl ?>/catalogo">Volver a la tienda</a>
    </main>
</body>
</html>