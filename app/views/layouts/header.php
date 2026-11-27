<?php
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
$usuarioActual = $_SESSION['usuario'] ?? null;
$tokenNavegacion = $_SESSION['csrf_token'] ?? '';
?>
<header class="encabezado">
    <a class="marca" href="<?= $baseUrl ?>/">Papelería en línea</a>

    <nav class="nav-principal" aria-label="Navegación principal">
        <?php if (($usuarioActual['rol'] ?? '') === 'administrador'): ?>
            <a href="<?= $baseUrl ?>/admin">Panel</a>
            <a href="<?= $baseUrl ?>/admin/productos">Productos</a>
            <a href="<?= $baseUrl ?>/admin/inventario">Inventario</a>

        <?php else: ?>
            <a href="<?= $baseUrl ?>/">Inicio</a>
            <a href="<?= $baseUrl ?>/catalogo">Catálogo</a>
            <a href="<?= $baseUrl ?>/carrito">Carrito</a>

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
</header>