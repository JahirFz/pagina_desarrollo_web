<?php
$error = $error ?? null;
$items = $items ?? [];
$total = $total ?? 0;
$usuario = $usuario ?? ['nombre' => ''];
$csrfToken = $csrfToken ?? '';
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar pedido | Papelería</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/../layouts/header.php'; ?>
    
    <main id="contenido" class="contenedor">
        <h1>Confirmar pedido</h1>
        <p>Cliente: <?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?></p>

        <?php if ($error): ?>
            <p class="mensaje-error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
            <a href="<?= $baseUrl ?>/carrito">Volver al carrito</a>
        <?php elseif (empty($items)): ?>
            <p class="estado-vacio">No hay artículos disponibles para confirmar.</p>
            <a href="<?= $baseUrl ?>/carrito">Volver al carrito</a>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <article class="tarjeta-producto">
                    <h2><?= htmlspecialchars($item['producto']['nombre'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p>Cantidad: <?= (int) $item['cantidad'] ?></p>
                    <p>Subtotal: $<?= number_format($item['subtotal'], 2) ?></p>
                </article>
            <?php endforeach; ?>

            <h2>Total: $<?= number_format($total, 2) ?></h2>
            <p>El pago de esta versión es simulado; no se realizará ningún cargo real.</p>

            <form method="post" action="<?= $baseUrl ?>/checkout/confirmar">
                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">Confirmar pedido</button>
            </form>

            <p><a href="<?= $baseUrl ?>/carrito">Volver al carrito</a></p>
        <?php endif; ?>
    </main>
</body>
</html>