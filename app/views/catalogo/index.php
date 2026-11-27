<?php
$error = $error ?? null;
$productos = $productos ?? [];
$csrfToken = $csrfToken ?? '';
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda | Papelería</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/../layouts/header.php'; ?>

    <main id="contenido" class="contenedor">
        <h2 class="titulo-seccion">Tienda</h2>

        <?php if ($error !== null): ?>
            <p class="mensaje-error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php elseif (empty($productos)): ?>
            <p class="estado-vacio">No hay productos disponibles por el momento.</p>
        <?php else: ?>
            <?php $categoriasCatalogo = array_unique(array_column($productos, 'categoria')); ?>

            <div class="filtros-catalogo">
                <label for="busqueda-productos">Buscar producto</label>
                <input
                    id="busqueda-productos"
                    type="search"
                    data-busqueda-productos
                    placeholder="Ej. cuaderno"
                >

                <label for="filtro-categoria">Filtrar por categoría</label>
                <select id="filtro-categoria" data-filtro-categoria>
                    <option value="">Todas las categorías</option>
                    <?php foreach ($categoriasCatalogo as $categoria): ?>
                        <option value="<?= htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <p class="estado-vacio" data-sin-resultados hidden>
                No se encontraron productos con esos filtros.
            </p>
            <section class="grid-productos">
                <?php foreach ($productos as $producto): ?>
                    <article class="tarjeta-producto"
                    data-producto
                    data-nombre="<?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                    data-categoria="<?= htmlspecialchars($producto['categoria'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <?php if (!empty($producto['imagen'])): ?>
                            <img class="foto-producto" src="<?= $baseUrl ?>/<?= htmlspecialchars($producto['imagen'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?>" width="400" height="300" loading="lazy" decoding="async">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></h3>

                        <p class="producto-categoria">
                            Categoría:
                            <?= htmlspecialchars($producto['categoria'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p>
                            <?= htmlspecialchars(
                                (string) ($producto['descripcion'] ?? ''),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </p>

                        <p class="producto-precio">
                            Precio: $<?= number_format((float) $producto['precio'], 2) ?>
                        </p>

                        <p>Existencias: <?= (int) $producto['existencias'] ?></p>

                        <form method="post" action="<?= $baseUrl ?>/carrito/agregar">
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
                            <button type="submit">Agregar al carrito</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
    <script src="<?= $baseUrl ?>/assets/js/app.js" defer></script>
</body>
</html>
