<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Request.php';
require_once __DIR__ . '/../models/Producto.php';

class CarritoController
{
    public function agregar(): void
    {
        if (!$this->csrfValido()) {
            $this->responderAgregar(false, 'La solicitud no es válida.');
        }

        $id = filter_var(
            $_POST['id_producto'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            $this->responderAgregar(false, 'El producto indicado no es válido.');
        }

        try {
            $modelo = new Producto(Database::connect());
            $producto = $modelo->obtenerPorId($id);

            if (
                !$producto ||
                (int) $producto['activo'] !== 1 ||
                (int) $producto['categoria_activa'] !== 1 ||
                (int) $producto['existencias'] < 1
            ) {
                $this->responderAgregar(false, 'El producto no está disponible.');
            }

            $cantidadActual = (int) ($_SESSION['carrito'][$id] ?? 0);

            if ($cantidadActual + 1 > (int) $producto['existencias']) {
                $this->responderAgregar(false, 'No hay más existencias de ese producto.');
            }

            $_SESSION['carrito'][$id] = $cantidadActual + 1;
            $this->responderAgregar(true, 'Producto agregado al carrito.');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->responderAgregar(false, 'No se pudo agregar el producto.');
        }
    }

    public function index(): void
    {
        $productosCarrito = [];
        $total = 0;
        $error = null;
        $mensaje = $_SESSION['mensaje_carrito'] ?? null;
        unset($_SESSION['mensaje_carrito']);

        try {
            $modelo = new Producto(Database::connect());

            foreach ($_SESSION['carrito'] ?? [] as $id => $cantidad) {
                $id = (int) $id;
                $cantidad = (int) $cantidad;
                $producto = $modelo->obtenerPorId($id);

                if (
                    !$producto ||
                    (int) $producto['activo'] !== 1 ||
                    (int) $producto['categoria_activa'] !== 1 ||
                    (int) $producto['existencias'] < 1
                ) {
                    unset($_SESSION['carrito'][$id]);
                    continue;
                }

                if ($cantidad > (int) $producto['existencias']) {
                    $cantidad = (int) $producto['existencias'];
                    $_SESSION['carrito'][$id] = $cantidad;
                }

                $subtotal = (float) $producto['precio'] * $cantidad;
                $total += $subtotal;

                $productosCarrito[] = [
                    'producto' => $producto,
                    'cantidad' => $cantidad,
                    'subtotal' => $subtotal,
                ];
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'No se pudo cargar el carrito.';
        }

        $csrfToken = $_SESSION['csrf_token'] ?? '';
        require __DIR__ . '/../views/carrito/index.php';
    }

    public function eliminar(): void
    {
        if (!$this->csrfValido()) {
            $this->redirigir('La solicitud no es válida.');
        }

        $id = filter_var(
            $_POST['id_producto'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id) {
            unset($_SESSION['carrito'][$id]);
        }

        $this->redirigir('Producto eliminado del carrito.');
    }

    public function disminuir(): void
    {
        if (!$this->csrfValido()) {
            $this->redirigir('La solicitud no es válida.');
        }

        $id = filter_var(
            $_POST['id_producto'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id && isset($_SESSION['carrito'][$id])) {
            $cantidad = (int) $_SESSION['carrito'][$id] - 1;

            if ($cantidad < 1) {
                unset($_SESSION['carrito'][$id]);
                $this->redirigir('Producto eliminado del carrito.');
            }

            $_SESSION['carrito'][$id] = $cantidad;
        }

        $this->redirigir('Cantidad actualizada.');
    }

    /**
     * Al agregar desde la tienda con JavaScript se responde JSON (la página no cambia);
     * sin JavaScript se mantiene la redirección al carrito.
     */
    private function responderAgregar(bool $ok, string $mensaje): void
    {
        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'fetch') {
            $this->redirigir($mensaje);
        }

        http_response_code($ok ? 200 : 422);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode([
            'ok' => $ok,
            'mensaje' => $mensaje,
            'cantidad' => array_sum(array_map('intval', $_SESSION['carrito'] ?? [])),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function csrfValido(): bool
    {
        return Request::csrfValido();
    }

    private function redirigir(string $mensaje): void
    {
        $_SESSION['mensaje_carrito'] = $mensaje;
        header('Location: ' . BASE_URL . '/carrito');
        exit;
    }
}
