<!DOCTYPE html>
<html lang="es" data-type="product" data-radius="soft" data-buttons="solid">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papelería en línea</title>
    <meta name="page-type" content="product">
    <meta name="site-kind" content="other">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="Útiles escolares, artículos de oficina y materiales para tus proyectos. Elige tus productos, agrégalos al carrito y confirma tu pedido.">
    <meta property="og:title" content="Papelería en línea">
    <meta property="og:description" content="Útiles escolares, artículos de oficina y materiales para tus proyectos.">
    <meta property="og:image" content="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/img/photo-d184.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/design/motion/motion.css">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/home.css">
    <script>document.documentElement.classList.add('m-enter');setTimeout(()=>document.documentElement.classList.add('m-enter-done'),700)</script>
</head>
<body class="home-page">
    <?php require __DIR__ . '/../layouts/header.php'; ?>
    <main id="contenido" class="inicio">
      <section class="hero hero--product" data-enter aria-labelledby="titulo-inicio">
       <div class="wrap">
        <div class="hero-text hero__in">
        <div class="hero-head">
         <h1 id="titulo-inicio">Papelería para tus proyectos</h1>
         <div class="hero-copy">
          <p class="hero__lead">Útiles escolares, artículos de oficina y materiales para tus proyectos.</p>
          <p class="hero-fact">Compra en 3 pasos: elige, agrega al carrito y confirma tu pedido.</p>
          <a class="boton btn btn--primary" href="<?= $baseUrl ?>/catalogo">Explorar tienda <span aria-hidden="true">&rarr;</span></a>
         </div>
        </div>
        <div class="hero__stage">
         <picture>
         <source media="(max-width: 700px)" srcset="<?= $baseUrl ?>/assets/img/photo-d184-960.jpg">
         <img src="<?= $baseUrl ?>/assets/img/photo-d184.jpg"
              width="1920" height="1280" alt="Cuaderno de papelería con hojas cuadriculadas y encuadernación de espiral"
              fetchpriority="high" decoding="async" data-source="library-057" data-subject="product">
         </picture>
        </div>
       </div>
       </div>
      </section>
    </main>
    <footer class="closing" data-moment="word-highlight" aria-labelledby="titulo-cierre">
     <div class="wrap">
      <div class="closing__cta">
       <h2 id="titulo-cierre">Materiales para estudiar y trabajar</h2>
       <p class="mo-wh__text">De la primera hoja a tu próximo proyecto. Encuentra cuadernos, lápices y colores en nuestra tienda.</p>
       <a class="boton btn btn--primary" href="<?= $baseUrl ?>/catalogo">Explorar tienda <span aria-hidden="true">&rarr;</span></a>
      </div>
      <div class="closing__links">
       <div class="footer-directory">
        <p class="footer-name">Papelería en línea</p>
        <nav aria-label="Enlaces al pie"><a href="<?= $baseUrl ?>/catalogo">Tienda</a><a class="enlace-carrito" href="<?= $baseUrl ?>/carrito" aria-label="Carrito de compras" title="Carrito de compras"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 3h2l2.4 12h11.2L21 7H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg></a><a href="<?= $baseUrl ?>/login">Iniciar sesión</a></nav>
       </div>
       <a class="footer-credit" href="<?= $baseUrl ?>/assets/img/creditos.html">Fotografía de Wikimedia Commons</a>
      </div>
     </div>
    </footer>
    <script type="module" src="<?= $baseUrl ?>/assets/design/motion/motion.js"></script>
    <script type="module" src="<?= $baseUrl ?>/assets/design/moments/moments.js"></script>
</body>
</html>
