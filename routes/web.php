<?php

$homeController = new HomeController();

$router->get('/', [$homeController, 'index']);
$router->get('/inicio', [$homeController, 'index']);

$catalogoController = new CatalogoController();
$router->get('/catalogo', [$catalogoController, 'index']);

$carritoController = new CarritoController();

$router->get('/carrito', [$carritoController, 'index']);
$router->post('/carrito/agregar', [$carritoController, 'agregar']);
$router->post('/carrito/eliminar', [$carritoController, 'eliminar']);
$router->post('/carrito/disminuir', [$carritoController, 'disminuir']);

$authController = new AuthController();

$router->get('/login', [$authController, 'login']);
$router->post('/login', [$authController, 'iniciar']);

$router->get('/registro', [$authController, 'registro']);
$router->post('/registro', [$authController, 'registrar']);

$router->post('/logout', [$authController, 'cerrarSesion']);

$checkoutController = new CheckoutController();

$router->get('/checkout', [$checkoutController, 'index']);
$router->post('/checkout/confirmar', [$checkoutController, 'confirmar']);
$router->get('/pedido-confirmado', [$checkoutController, 'confirmado']);

$adminController = new AdminController();
$router->get('/admin', [$adminController, 'index']);

$adminProductoController = new AdminProductoController();

$router->get('/admin/productos', [$adminProductoController, 'index']);
$router->get('/admin/productos/nuevo', [$adminProductoController, 'nuevo']);
$router->post('/admin/productos/guardar', [$adminProductoController, 'guardar']);
$router->get('/admin/productos/editar', [$adminProductoController, 'editar']);
$router->post('/admin/productos/estado', [$adminProductoController, 'cambiarEstado']);

$adminInventarioController = new AdminInventarioController();

$router->get('/admin/inventario', [$adminInventarioController, 'index']);
$router->post('/admin/inventario/agregar', [$adminInventarioController, 'agregar']);