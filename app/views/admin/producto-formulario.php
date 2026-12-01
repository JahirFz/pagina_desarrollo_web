<?php
$formulario = $formulario ?? [];
$categorias = $categorias ?? [];
$error = $error ?? null;
$csrfToken = $csrfToken ?? '';
$baseUrl = $baseUrl ?? htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es" data-type="product" data-radius="soft" data-motion>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= $baseUrl ?>/assets/img/logo.svg" type="image/svg+xml">
    <title>Nuevo producto | La Hoja en Blanco</title>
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
    
    <main id="contenido" class="contenedor pagina-producto">
        <h1><?= !empty($formulario['id_producto']) ? 'Editar producto' : 'Agregar producto' ?></h1>

        <p><a href="<?= $baseUrl ?>/admin/productos">Volver a productos</a></p>

        <?php if ($error): ?>
            <p class="mensaje-error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" action="<?= $baseUrl ?>/admin/productos/guardar">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
            >

            <input
                type="hidden"
                name="id_producto"
                value="<?= htmlspecialchars((string) ($formulario['id_producto'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="nombre">Nombre del producto</label>
            <input
                id="nombre"
                name="nombre"
                type="text"
                maxlength="120"
                required
                value="<?= htmlspecialchars($formulario['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="id_categoria">Categoría</label>
            <select id="id_categoria" name="id_categoria" required>
                <option value="">Selecciona una categoría</option>

                <?php foreach ($categorias as $categoria): ?>
                    <option
                        value="<?= (int) $categoria['id_categoria'] ?>"
                        <?= (string) ($formulario['id_categoria'] ?? '') ===
                            (string) $categoria['id_categoria'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($categoria['nombre'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="4"><?= htmlspecialchars(
                $formulario['descripcion'] ?? '',
                ENT_QUOTES,
                'UTF-8'
            ) ?></textarea>

            <label for="foto">Foto del producto (opcional)</label>
            <?php if (!empty($formulario['imagen'])): ?>
                <img class="foto-producto foto-producto--previa" src="<?= $baseUrl ?>/<?= htmlspecialchars($formulario['imagen'], ENT_QUOTES, 'UTF-8') ?>" alt="Foto actual del producto" width="240" height="180">
            <?php endif; ?>
            <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="foto-ayuda">
            <p id="foto-ayuda">JPG, PNG o WebP, máximo 2 MB y 6000 × 6000 píxeles. Si no seleccionas otra foto, se conserva la actual.</p>

            <label for="precio">Precio</label>
            <input
                id="precio"
                name="precio"
                type="number"
                min="0.01"
                step="0.01"
                required
                value="<?= htmlspecialchars((string) ($formulario['precio'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
            >

            <?php if (empty($formulario['id_producto'])): ?>
            <label for="existencias">Existencias iniciales</label>
            <input
                id="existencias"
                name="existencias"
                type="number"
                min="0"
                step="1"
                required
                value="<?= htmlspecialchars((string) ($formulario['existencias'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>"
            >
        <?php else: ?>
            <p>Existencias actuales: <?= (int) ($formulario['existencias'] ?? 0) ?></p>

            <label>
                <input
                    type="checkbox"
                    name="activo"
                    value="1"
                    <?= !empty($formulario['activo']) ? 'checked' : '' ?>
                >
                Producto activo
            </label>
        <?php endif; ?>

            <button type="submit">Guardar producto</button>
        </form>
    </main>
    <script type="module" src="<?= $baseUrl ?>/assets/design/motion/motion.js"></script>
</body>
</html>
