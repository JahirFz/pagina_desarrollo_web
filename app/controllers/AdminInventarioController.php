<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Request.php';
require_once __DIR__ . '/../models/Producto.php';

class AdminInventarioController
{
    public function index(): void
    {
        if (!$this->autorizar()) {
            return;
        }

        $productos = [];
        $error = null;
        $mensaje = $_SESSION['mensaje_inventario'] ?? null;
        unset($_SESSION['mensaje_inventario']);

        $csrfToken = $_SESSION['csrf_token'] ?? '';
        $baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');

        try {
            $modelo = new Producto(Database::connect());
            $productos = $modelo->listarTodos();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'No se pudo cargar el inventario.';
        }

        require __DIR__ . '/../views/admin/inventario.php';
    }

    public function agregar(): void
    {
        if (!$this->autorizar()) {
            return;
        }

        if (
            !Request::csrfValido()
        ) {
            $_SESSION['mensaje_inventario'] = 'La solicitud expiró. Intenta de nuevo.';
            header('Location: ' . BASE_URL . '/admin/inventario');
            exit;
        }

        $idProducto = filter_var(
            $_POST['id_producto'] ?? null,
            FILTER_VALIDATE_INT
        );
        $cantidad = filter_var(
            $_POST['cantidad'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$idProducto || $cantidad === false || $cantidad < 1) {
            $_SESSION['mensaje_inventario'] = 'Indica un producto y una cantidad válida.';
            header('Location: ' . BASE_URL . '/admin/inventario');
            exit;
        }

        try {
            $modelo = new Producto(Database::connect());
            $modelo->agregarExistencias(
                $idProducto,
                $cantidad,
                (int) $_SESSION['usuario']['id_usuario']
            );

            $_SESSION['mensaje_inventario'] = 'Existencias actualizadas.';
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $_SESSION['mensaje_inventario'] = 'No se pudo actualizar el inventario.';
        }

        header('Location: ' . BASE_URL . '/admin/inventario');
        exit;
    }

    private function autorizar(): bool
    {
        if (empty($_SESSION['usuario'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        if (($_SESSION['usuario']['rol'] ?? '') !== 'administrador') {
            http_response_code(403);
            echo 'Acceso restringido.';
            return false;
        }

        return true;
    }
}