<?php
$error = $error ?? null;
$csrfToken = $csrfToken ?? '';
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es" data-type="product" data-radius="soft" data-motion>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= $baseUrl ?>/assets/img/logo.svg" type="image/svg+xml">
    <title>Crear cuenta | La Hoja en Blanco</title>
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

    <main id="contenido" class="contenedor pagina-auth">
        <h1>Crear cuenta</h1>

        <?php if ($error): ?>
            <p class="mensaje-error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form method="post" action="<?= $baseUrl ?>/registro" data-formulario-registro>
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <label for="nombre">Nombre</label>
            <input id="nombre" name="nombre" type="text" maxlength="100" required
                   autocomplete="name">

            <label for="correo">Correo electrónico</label>
            <input id="correo" name="correo" type="email" required autocomplete="email">

            <label for="password">Contraseña</label>
            <input id="password" name="password" type="password" minlength="8" required
                   autocomplete="new-password">
            <button type="button" data-mostrar-password="password">
                Mostrar contraseña
            </button>

            <label for="confirmar_password">Confirmar contraseña</label>
            <input id="confirmar_password" name="confirmar_password" type="password"
                   minlength="8" required autocomplete="new-password">
            <button type="button" data-mostrar-password="confirmar_password">
                Mostrar contraseña
            </button>

            <button type="submit">Crear cuenta</button>
        </form>

        <p>¿Ya tienes cuenta? <a href="<?= $baseUrl ?>/login">Iniciar sesión</a></p>
    </main>
    <script src="<?= $baseUrl ?>/assets/js/app.js?v=<?= @filemtime(__DIR__ . '/../../../public/assets/js/app.js') ?>" defer></script>
    <script type="module" src="<?= $baseUrl ?>/assets/design/motion/motion.js"></script>
</body>
</html>