<?php $baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>
<footer class="tienda-footer">
    <div class="wrap tienda-footer__grid">
        <div>
            <p class="tienda-footer__marca"><img src="<?= $baseUrl ?>/assets/img/logo.svg" width="32" height="32" alt="" aria-hidden="true">La Hoja en Blanco</p>
            <p>Útiles escolares, artículos de oficina y materiales para tus proyectos.</p>
        </div>
        <nav aria-label="Tienda">
            <p class="tienda-footer__titulo">Tienda</p>
            <a href="<?= $baseUrl ?>/catalogo">Todos los productos</a>
            <a href="<?= $baseUrl ?>/carrito">Carrito</a>
        </nav>
        <nav aria-label="Cuenta">
            <p class="tienda-footer__titulo">Tu cuenta</p>
            <a href="<?= $baseUrl ?>/login">Ingresa</a>
            <a href="<?= $baseUrl ?>/registro">Crea tu cuenta</a>
        </nav>
    </div>
    <div class="wrap tienda-footer__legal">
        <a href="<?= $baseUrl ?>/assets/img/creditos.html">Créditos de fotografía</a>
    </div>
</footer>
