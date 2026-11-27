<?php
$mensaje = $mensaje ?? null;
$error = $error ?? null;
$productosCarrito = $productosCarrito ?? [];
$total = $total ?? 0;
$csrfToken = $csrfToken ?? '';
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito | Papelería</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/../layouts/header.php'; ?>

    <main id="contenido" class="contenedor">
        <h2 class="titulo-seccion">Carrito de compras</h2>

        <?php if ($mensaje): ?>
            <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="mensaje-error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php elseif (empty($productosCarrito)): ?>
            <p class="estado-vacio">Tu carrito está vacío.</p>
        <?php else: ?>
            <?php foreach ($productosCarrito as $item): ?>
                <?php $producto = $item['producto']; ?>

                <article class="tarjeta-producto">
                    <h3><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p>Cantidad: <?= (int) $item['cantidad'] ?></p>
                    <p>Subtotal: $<?= number_format($item['subtotal'], 2) ?></p>

                    <form method="post" action="<?= $baseUrl ?>/carrito/eliminar">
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
                        <button type="submit">Eliminar</button>
                    </form>
                </article>
            <?php endforeach; ?>

            <h3>Total: $<?= number_format($total, 2) ?></h3>
        <?php endif; ?>
        <p>
            <a href="<?= $baseUrl ?>/checkout">Proceder a pagar</a>
        </p>

        <a href="<?= $baseUrl ?>/catalogo">Continuar comprando</a>
    </main>
</body>
</html>