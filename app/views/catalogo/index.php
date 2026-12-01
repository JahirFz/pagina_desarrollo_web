<?php
require_once __DIR__ . '/../../core/Vista.php';
$error = $error ?? null;
$productos = $productos ?? [];
$csrfToken = $csrfToken ?? '';
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
$categoriaSeleccionada = is_string($_GET['categoria'] ?? null) ? $_GET['categoria'] : '';
$conteoCategorias = array_count_values(array_column($productos, 'categoria'));
ksort($conteoCategorias);
?>
<!DOCTYPE html>
<html lang="es" data-type="product" data-radius="soft" data-motion>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= $baseUrl ?>/assets/img/logo.svg" type="image/svg+xml">
    <title>Tienda | La Hoja en Blanco</title>
    <meta name="description" content="Cuadernos, lápices, colores y material escolar. Filtra por categoría y ordena por precio.">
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
            <a href="<?= $baseUrl ?>/">Inicio</a><span aria-hidden="true">›</span><span>Tienda</span>
        </nav>

        <?php if ($error !== null): ?>
            <h1>Tienda</h1>
            <p class="mensaje-error"><?= Vista::e($error) ?></p>
        <?php elseif (empty($productos)): ?>
            <h1>Tienda</h1>
            <p class="estado-vacio">No hay productos disponibles por el momento.</p>
        <?php else: ?>
            <div class="catalogo">
                <aside class="panel filtros" aria-labelledby="titulo-filtros">
                    <h2 id="titulo-filtros">Filtrar</h2>
                    <fieldset>
                        <legend>Categorías</legend>
                        <label class="filtros__opcion">
                            <input type="radio" name="categoria" value="" data-filtro-categoria
                                <?= $categoriaSeleccionada === '' ? 'checked' : '' ?>>
                            Todas
                            <span class="filtros__contador"><?= count($productos) ?></span>
                        </label>
                        <?php foreach ($conteoCategorias as $categoria => $cantidad): ?>
                            <label class="filtros__opcion">
                                <input type="radio" name="categoria" value="<?= Vista::e($categoria) ?>" data-filtro-categoria
                                    <?= $categoriaSeleccionada === $categoria ? 'checked' : '' ?>>
                                <?= Vista::e($categoria) ?>
                                <span class="filtros__contador"><?= $cantidad ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                </aside>

                <section aria-labelledby="titulo-tienda">
                    <h1 id="titulo-tienda" class="titulo-pagina" data-titulo-catalogo>
                        <?= $categoriaSeleccionada !== '' ? Vista::e($categoriaSeleccionada) : 'Todos los productos' ?>
                    </h1>
                    <div class="barra-resultados">
                        <p aria-live="polite"><strong data-total-resultados><?= count($productos) ?></strong> resultados</p>
                        <div class="orden">
                            <label for="orden-productos">Ordenar por</label>
                            <select id="orden-productos" data-orden-productos>
                                <option value="relevancia">Más relevantes</option>
                                <option value="precio-asc">Menor precio</option>
                                <option value="precio-desc">Mayor precio</option>
                                <option value="nombre">Nombre (A-Z)</option>
                            </select>
                        </div>
                    </div>

                    <div class="estado-vacio" data-sin-resultados hidden>
                        <h2>No encontramos productos</h2>
                        <p>Revisa la ortografía o prueba con otra categoría.</p>
                    </div>

                    <div class="grid-tienda" data-grid-productos>
                        <?php foreach ($productos as $producto): ?>
                            <?php require __DIR__ . '/../partials/producto-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/../layouts/footer.php'; ?>
    <script src="<?= $baseUrl ?>/assets/js/app.js?v=<?= @filemtime(__DIR__ . '/../../../public/assets/js/app.js') ?>" defer></script>
    <script type="module" src="<?= $baseUrl ?>/assets/design/motion/motion.js"></script>
</body>
</html>
