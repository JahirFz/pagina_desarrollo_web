<?php
require_once __DIR__ . '/../../core/Vista.php';
$productos = $productos ?? [];
$categorias = $categorias ?? [];
$csrfToken = $csrfToken ?? '';
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');

$conteoCategorias = array_count_values(array_column($productos, 'categoria'));
$destacados = array_slice($productos, 0, 10);
$iconosCategoria = [
    '<path d="M6 3h11a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6zM6 3v18M10 8h5M10 12h5"/>',
    '<path d="m15 4 5 5L9 20H4v-5z"/><path d="m13 6 5 5"/>',
    '<circle cx="12" cy="12" r="9"/><circle cx="8.5" cy="10" r="1.3"/><circle cx="12" cy="7.5" r="1.3"/><circle cx="15.5" cy="10" r="1.3"/><path d="M12 21a3 3 0 0 1 0-6h2"/>',
];
?>
<!DOCTYPE html>
<html lang="es" data-type="product" data-radius="soft" data-motion>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papelería en línea | Útiles escolares y de oficina</title>
    <meta name="description" content="Útiles escolares, artículos de oficina y materiales para tus proyectos. Elige tus productos, agrégalos al carrito y confirma tu pedido.">
    <meta name="theme-color" content="#12306b">
    <meta property="og:title" content="Papelería en línea">
    <meta property="og:description" content="Útiles escolares, artículos de oficina y materiales para tus proyectos.">
    <meta property="og:image" content="<?= $baseUrl ?>/assets/img/photo-d184.jpg">
    <meta name="page-type" content="product">
    <meta name="site-kind" content="other">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wdth,wght@12..96,75..100,400..700&family=Figtree:wght@400..600&display=swap">
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../../../public/assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/design/motion/motion.css">
<script>document.documentElement.classList.add('m-enter');setTimeout(()=>document.documentElement.classList.add('m-enter-done'),700)</script>
</head>
<body>
    <?php require __DIR__ . '/../layouts/header.php'; ?>

    <main id="contenido" class="wrap">
        <section class="banner hero" data-enter aria-labelledby="titulo-inicio">
            <div class="banner__texto">
                <p class="banner__etiqueta">Regreso a clases</p>
                <h1 id="titulo-inicio">Todo para tus cuadernos, tareas y proyectos</h1>
                <p>Útiles escolares y artículos de oficina. Elige, agrega al carrito y confirma tu pedido en 3 pasos.</p>
                <a class="boton btn btn--primary btn--xl" href="<?= $baseUrl ?>/catalogo">Ver todos los productos</a>
            </div>
            <div class="banner__foto hero__media">
                <picture>
                    <source media="(max-width: 700px)" srcset="<?= $baseUrl ?>/assets/img/photo-d184-960.jpg">
                    <img src="<?= $baseUrl ?>/assets/img/photo-d184-1280.jpg" width="1280" height="853"
                         alt="Cuaderno con hojas cuadriculadas y encuadernación de espiral" fetchpriority="high">
                </picture>
            </div>
        </section>

        <?php if ($categorias): ?>
            <section class="seccion" aria-labelledby="titulo-categorias">
                <div class="seccion__cabecera">
                    <h2 id="titulo-categorias">Compra por categoría</h2>
                </div>
                <div class="categorias-rapidas">
                    <?php foreach ($categorias as $i => $categoria): ?>
                        <?php $total = $conteoCategorias[$categoria['nombre']] ?? 0; ?>
                        <a class="categoria-tile card" href="<?= $baseUrl ?>/catalogo?categoria=<?= rawurlencode($categoria['nombre']) ?>">
                            <span class="categoria-tile__icono" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" focusable="false"><?= $iconosCategoria[$i % count($iconosCategoria)] ?></svg>
                            </span>
                            <span>
                                <?= Vista::e($categoria['nombre']) ?>
                                <small><?= $total ?> <?= $total === 1 ? 'producto' : 'productos' ?></small>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <section class="seccion" aria-labelledby="titulo-destacados">
            <div class="seccion__cabecera">
                <h2 id="titulo-destacados">Productos destacados</h2>
                <a class="link" href="<?= $baseUrl ?>/catalogo">Ver todos</a>
            </div>
            <?php if ($destacados): ?>
                <div class="grid-tienda">
                    <?php foreach ($destacados as $producto): ?>
                        <?php require __DIR__ . '/../partials/producto-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="estado-vacio">Pronto tendremos productos disponibles.</p>
            <?php endif; ?>
        </section>

        <section class="seccion" aria-labelledby="titulo-pasos">
            <h2 id="titulo-pasos" class="sr-only">Cómo comprar</h2>
            <ol class="panel pasos">
                <li class="paso"><span class="paso__numero">1</span><div><h3>Elige tus productos</h3><p>Busca por nombre o explora por categoría.</p></div></li>
                <li class="paso"><span class="paso__numero">2</span><div><h3>Revisa tu carrito</h3><p>Ajusta cantidades antes de continuar.</p></div></li>
                <li class="paso"><span class="paso__numero">3</span><div><h3>Confirma tu pedido</h3><p>Inicia sesión y recibe tu número de pedido.</p></div></li>
            </ol>
        </section>
    </main>

    <?php require __DIR__ . '/../layouts/footer.php'; ?>
    <script type="module" src="<?= $baseUrl ?>/assets/design/motion/motion.js"></script>
</body>
</html>
