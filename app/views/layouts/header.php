<?php
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
$usuarioActual = $_SESSION['usuario'] ?? null;
$tokenNavegacion = $_SESSION['csrf_token'] ?? '';
?>
<header class="encabezado nav">
  <div class="wrap nav__bar">
    <a class="skip-link" href="#contenido">Saltar al contenido</a>
    <a class="marca" href="<?= $baseUrl ?>/">Papelería en línea</a>

    <details class="menu-principal" open>
    <summary class="menu-toggle">Menú</summary>
    <nav class="nav-principal" aria-label="Navegación principal">
        <?php if (($usuarioActual['rol'] ?? '') === 'administrador'): ?>
            <a href="<?= $baseUrl ?>/admin">Panel</a>
            <a href="<?= $baseUrl ?>/admin/productos">Productos</a>
            <a href="<?= $baseUrl ?>/admin/inventario">Inventario</a>

        <?php else: ?>
            <a href="<?= $baseUrl ?>/">Inicio</a>
            <a href="<?= $baseUrl ?>/catalogo">Tienda</a>
            <a class="enlace-carrito" href="<?= $baseUrl ?>/carrito" aria-label="Carrito de compras" title="Carrito de compras"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 3h2l2.4 12h11.2L21 7H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg></a>

            <?php if (!$usuarioActual): ?>
                <a href="<?= $baseUrl ?>/login">Iniciar sesión</a>
                <a href="<?= $baseUrl ?>/registro">Crear cuenta</a>
            <?php else: ?>
                <span>
                    Hola,
                    <?= htmlspecialchars($usuarioActual['nombre'], ENT_QUOTES, 'UTF-8') ?>
                </span>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($usuarioActual): ?>
            <form method="post" action="<?= $baseUrl ?>/logout">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($tokenNavegacion, ENT_QUOTES, 'UTF-8') ?>"
                >
                <button type="submit">Cerrar sesión</button>
            </form>
        <?php endif; ?>
    </nav>
    </details>
  </div>
</header>
<script src="<?= $baseUrl ?>/assets/js/navigation.js" defer></script>
