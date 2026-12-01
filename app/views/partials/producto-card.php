<?php
/** @var array $producto  @var string $baseUrl  @var string $csrfToken */
$existencias = (int) $producto['existencias'];
?>
<article class="producto-card card"
         data-producto
         data-nombre="<?= Vista::e($producto['nombre']) ?>"
         data-categoria="<?= Vista::e($producto['categoria']) ?>"
         data-precio="<?= (float) $producto['precio'] ?>">
    <div class="producto-card__media">
        <?= Vista::fotoProducto($producto, $baseUrl) ?>
    </div>
    <div class="producto-card__cuerpo">
        <p class="producto-card__categoria"><?= Vista::e($producto['categoria']) ?></p>
        <h3 class="producto-card__nombre"><?= Vista::e($producto['nombre']) ?></h3>
        <?php if (!empty($producto['descripcion'])): ?>
            <p class="producto-card__desc"><?= Vista::e((string) $producto['descripcion']) ?></p>
        <?php endif; ?>
        <?= Vista::precio((float) $producto['precio']) ?>
        <?php if ($existencias <= 5): ?>
            <p class="stock stock--bajo">¡Últimas <?= $existencias ?> piezas!</p>
        <?php else: ?>
            <p class="stock">Disponible · <?= $existencias ?> en existencia</p>
        <?php endif; ?>
        <form method="post" action="<?= $baseUrl ?>/carrito/agregar" data-agregar-carrito>
            <input type="hidden" name="csrf_token" value="<?= Vista::e($csrfToken) ?>">
            <input type="hidden" name="id_producto" value="<?= (int) $producto['id_producto'] ?>">
            <button type="submit" class="btn btn--primary">Agregar al carrito</button>
        </form>
    </div>
</article>
