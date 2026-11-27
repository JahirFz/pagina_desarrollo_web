<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Request.php';
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Pedido.php';

class CheckoutController
{
    public function index(): void
    {
        if (!$this->exigirCliente()) {
            return;
        }

        if (empty($_SESSION['carrito'])) {
            header('Location: ' . BASE_URL . '/carrito');
            exit;
        }

        $error = $_SESSION['error_checkout'] ?? null;
        unset($_SESSION['error_checkout']);

        $items = [];
        $total = 0;

        try {
            $modelo = new Producto(Database::connect());

            foreach ($_SESSION['carrito'] as $id => $cantidad) {
                $producto = $modelo->obtenerPorId((int) $id);
                $cantidad = (int) $cantidad;

                if (
                    !$producto ||
                    (int) $producto['activo'] !== 1 ||
                    (int) $producto['categoria_activa'] !== 1 ||
                    (int) $producto['existencias'] < $cantidad
                ) {
                    $error = 'El stock cambió. Regresa al carrito y revisa los artículos.';
                    continue;
                }

                $subtotal = (float) $producto['precio'] * $cantidad;
                $total += $subtotal;

                $items[] = [
                    'producto' => $producto,
                    'cantidad' => $cantidad,
                    'subtotal' => $subtotal,
                ];
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'No se pudo cargar el resumen del pedido.';
        }

        $usuario = $_SESSION['usuario'];
        $csrfToken = $_SESSION['csrf_token'] ?? '';

        require __DIR__ . '/../views/carrito/checkout.php';
    }

    public function confirmar(): void
    {
        if (!$this->exigirCliente()) {
            return;
        }

        if (
            !Request::csrfValido()
        ) {
            $_SESSION['error_checkout'] = 'La solicitud expiró. Intenta de nuevo.';
            header('Location: ' . BASE_URL . '/checkout');
            exit;
        }

        try {
            $modelo = new Pedido(Database::connect());
            $idPedido = $modelo->crearDesdeCarrito(
                (int) $_SESSION['usuario']['id_usuario'],
                $_SESSION['carrito'] ?? []
            );

            unset($_SESSION['carrito']);
            $_SESSION['ultimo_pedido'] = $idPedido;

            header('Location: ' . BASE_URL . '/pedido-confirmado');
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['error_checkout'] = 'No se pudo registrar el pedido.';
        } catch (RuntimeException $e) {
            $_SESSION['error_checkout'] = $e->getMessage();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $_SESSION['error_checkout'] = 'No se pudo registrar el pedido.';
        }

        header('Location: ' . BASE_URL . '/checkout');
        exit;
    }

    public function confirmado(): void
    {
        if (!$this->exigirCliente()) {
            return;
        }

        $idPedido = (int) ($_SESSION['ultimo_pedido'] ?? 0);

        if ($idPedido < 1) {
            header('Location: ' . BASE_URL . '/catalogo');
            exit;
        }

        try {
            $modelo = new Pedido(Database::connect());
            $datos = $modelo->obtenerParaUsuario(
                $idPedido,
                (int) $_SESSION['usuario']['id_usuario']
            );
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            echo 'No se pudo cargar la confirmación del pedido.';
            return;
        }

        if (!$datos) {
            http_response_code(404);
            echo 'Pedido no encontrado.';
            return;
        }

        $baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
        require __DIR__ . '/../views/carrito/confirmado.php';
    }

    private function exigirCliente(): bool
    {
        if (empty($_SESSION['usuario'])) {
            $_SESSION['destino_login'] = '/checkout';
            header('Location: ' . BASE_URL . '/login');
            return false;
        }

        if (($_SESSION['usuario']['rol'] ?? '') !== 'cliente') {
            http_response_code(403);
            echo 'Acceso restringido.';
            return false;
        }

        return true;
    }
}
