<?php
$error = $error ?? null;
$csrfToken = $csrfToken ?? '';
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Papelería</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/../layouts/header.php'; ?>

    <main id="contenido" class="contenedor pagina-auth">
        <h1>Iniciar sesión</h1>

        <?php if ($error): ?>
            <p class="mensaje-error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form method="post" action="<?= $baseUrl ?>/login">
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <label for="correo">Correo electrónico</label>
            <input id="correo" name="correo" type="email" required autocomplete="email">

            <label for="password">Contraseña</label>
            <input id="password" name="password" type="password" required
                   autocomplete="current-password">

            <button type="submit">Iniciar sesión</button>
        </form>

        <p>¿No tienes cuenta? <a href="<?= $baseUrl ?>/registro">Crear cuenta</a></p>
        <p><a href="<?= $baseUrl ?>/catalogo">Volver a la tienda</a></p>
    </main>
    <script src="<?= $baseUrl ?>/assets/js/app.js" defer></script>
</body>
</html>