<?php
require_once __DIR__ . '/../../core/Vista.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../models/Producto.php';

$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
$usuarioActual = $_SESSION['usuario'] ?? null;
$tokenNavegacion = $_SESSION['csrf_token'] ?? '';
$esAdmin = ($usuarioActual['rol'] ?? '') === 'administrador';
$cantidadCarrito = array_sum(array_map('intval', $_SESSION['carrito'] ?? []));
$busquedaActual = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
$categoriaActual = is_string($_GET['categoria'] ?? null) ? $_GET['categoria'] : '';

$categoriasNav = [];
if (!$esAdmin) {
    try {
        $categoriasNav = (new Producto(Database::connect()))->listarCategoriasActivas();
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }
}
?>
<a class="skip-link" href="#contenido">Saltar al contenido</a>
<header class="tienda-header">
    <div class="wrap tienda-header__barra">
        <a class="marca" href="<?= $baseUrl ?>/<?= $esAdmin ? 'admin' : '' ?>">
            <span class="marca__icono" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M6 3h11a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6z"/><path d="M6 3v18M10 8h5M10 12h5"/></svg>
            </span>
            <span class="marca__texto">Papelería<small>en línea</small></span>
        </a>

        <?php if (!$esAdmin): ?>
            <form class="buscador" action="<?= $baseUrl ?>/catalogo" method="get" role="search">
                <label class="sr-only" for="buscador-q">Buscar productos</label>
                <input id="buscador-q" type="search" name="q" data-busqueda-productos
                       value="<?= Vista::e($busquedaActual) ?>"
                       placeholder="Buscar cuadernos, lápices, colores…" autocomplete="off">
                <button type="submit" class="buscador__boton" aria-label="Buscar">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                </button>
            </form>
        <?php endif; ?>

        <nav class="cuenta" aria-label="Tu cuenta">
            <?php if ($esAdmin): ?>
                <a href="<?= $baseUrl ?>/admin">Panel</a>
                <a href="<?= $baseUrl ?>/admin/productos">Productos</a>
                <a href="<?= $baseUrl ?>/admin/inventario">Inventario</a>
            <?php elseif (!$usuarioActual): ?>
                <a href="<?= $baseUrl ?>/registro">Crea tu cuenta</a>
                <a href="<?= $baseUrl ?>/login">Ingresa</a>
            <?php else: ?>
                <span class="cuenta__saludo">Hola, <strong><?= Vista::e($usuarioActual['nombre']) ?></strong></span>
            <?php endif; ?>

            <?php if ($usuarioActual): ?>
                <form method="post" action="<?= $baseUrl ?>/logout">
                    <input type="hidden" name="csrf_token" value="<?= Vista::e($tokenNavegacion) ?>">
                    <button type="submit" class="cuenta__salir">Salir</button>
                </form>
            <?php endif; ?>

            <?php if (!$esAdmin): ?>
                <a class="enlace-carrito" href="<?= $baseUrl ?>/carrito"
                   aria-label="Carrito, <?= $cantidadCarrito ?> <?= $cantidadCarrito === 1 ? 'producto' : 'productos' ?>">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 3h2l2.4 12h11.2L21 7H6"/><circle cx="9" cy="20" r="1.2"/><circle cx="18" cy="20" r="1.2"/></svg>
                    <?php if ($cantidadCarrito > 0): ?>
                        <span class="enlace-carrito__contador" aria-hidden="true"><?= $cantidadCarrito > 99 ? '99+' : $cantidadCarrito ?></span>
                    <?php endif; ?>
                </a>
            <?php endif; ?>
        </nav>
    </div>

    <?php if (!$esAdmin): ?>
        <nav class="tienda-header__categorias" aria-label="Categorías">
            <div class="wrap">
                <a href="<?= $baseUrl ?>/catalogo"<?= $categoriaActual === '' && str_ends_with(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '', '/catalogo') ? ' aria-current="page"' : '' ?>>Todas las categorías</a>
                <?php foreach ($categoriasNav as $categoriaNav): ?>
                    <a href="<?= $baseUrl ?>/catalogo?categoria=<?= rawurlencode($categoriaNav['nombre']) ?>"<?= $categoriaActual === $categoriaNav['nombre'] ? ' aria-current="page"' : '' ?>>
                        <?= Vista::e($categoriaNav['nombre']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </nav>
    <?php endif; ?>
</header>
