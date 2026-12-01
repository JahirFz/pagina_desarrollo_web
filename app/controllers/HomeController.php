<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../models/Producto.php';

class HomeController
{
    public function index(): void
    {
        $productos = [];
        $categorias = [];

        try {
            $modelo = new Producto(Database::connect());
            $productos = $modelo->listarDisponibles();
            $categorias = $modelo->listarCategoriasActivas();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }

        $csrfToken = $_SESSION['csrf_token'] ?? '';
        require __DIR__ . '/../views/home/index.php';
    }
}
