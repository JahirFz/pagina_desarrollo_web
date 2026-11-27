<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../models/Producto.php';


class CatalogoController
{
    
    public function index(): void
    {
        $error = null;
        $productos = [];

        try {
            $modelo = new Producto(Database::connect());
            $productos = $modelo->listarDisponibles();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'No fue posible cargar el catálogo.';
        }
        $csrfToken = $_SESSION['csrf_token'] ?? '';
        require __DIR__ . '/../views/catalogo/index.php';
    }
}