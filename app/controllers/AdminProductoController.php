<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Request.php';
require_once __DIR__ . '/../core/FotoProducto.php';
require_once __DIR__ . '/../models/Producto.php';

class AdminProductoController
{
    public function index(): void
    {
        if (!$this->autorizar()) {
            return;
        }

        $productos = [];
        $error = null;
        $mensaje = $_SESSION['mensaje_producto'] ?? null;
        unset($_SESSION['mensaje_producto']);
        $baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');

        try {
            $modelo = new Producto(Database::connect());
            $productos = $modelo->listarTodos();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'No se pudo cargar la lista de productos.';
        }

        $csrfToken = $_SESSION['csrf_token'] ?? '';
        require __DIR__ . '/../views/admin/productos.php';
    }

    public function nuevo(): void
    {
        if (!$this->autorizar()) {
            return;
        }

        $this->mostrarFormulario([
            'id_producto' => '',
            'id_categoria' => '',
            'nombre' => '',
            'descripcion' => '',
            'precio' => '',
            'existencias' => '0',
            'activo' => 1,
        ]);
    }

    public function editar(): void
    {
        if (!$this->autorizar()) {
            return;
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            http_response_code(400);
            echo 'Identificador de producto inválido.';
            return;
        }

        try {
            $modelo = new Producto(Database::connect());
            $producto = $modelo->obtenerPorId($id);

            if (!$producto) {
                http_response_code(404);
                echo 'Producto no encontrado.';
                return;
            }

            $this->mostrarFormulario($producto);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            echo 'No se pudo cargar el producto.';
        }
    }

    public function guardar(): void
    {
        if (!$this->autorizar()) {
            return;
        }

        if (!$this->csrfValido()) {
            $_SESSION['mensaje_producto'] = 'La solicitud expiró. Intenta de nuevo.';
            header('Location: ' . BASE_URL . '/admin/productos');
            exit;
        }

        $idTexto = trim(Request::postString('id_producto', ''));
        $id = $idTexto === ''
            ? null
            : filter_var($idTexto, FILTER_VALIDATE_INT);

        $idCategoria = filter_var(
            $_POST['id_categoria'] ?? null,
            FILTER_VALIDATE_INT
        );
        $precio = filter_var(
            $_POST['precio'] ?? null,
            FILTER_VALIDATE_FLOAT
        );

        $formulario = [
            'id_producto' => $id ?: '',
            'id_categoria' => $idCategoria ?: '',
            'nombre' => trim(Request::postString('nombre', '')),
            'descripcion' => trim(Request::postString('descripcion', '')),
            'precio' => Request::postString('precio', ''),
            'existencias' => Request::postString('existencias', '0'),
            'activo' => isset($_POST['activo']) ? 1 : 0,
        ];

        $existencias = 0;

        if ($id === null) {
            $existencias = filter_var(
                $_POST['existencias'] ?? null,
                FILTER_VALIDATE_INT
            );
        }

        $datosInvalidos =
            ($idTexto !== '' && !$id) ||
            $formulario['nombre'] === '' ||
            strlen($formulario['nombre']) > 120 ||
            !$idCategoria ||
            $precio === false ||
            $precio <= 0 ||
            ($id === null && ($existencias === false || $existencias < 0));

        if ($datosInvalidos) {
            $this->mostrarFormulario(
                $formulario,
                'Revisa el nombre, la categoría, el precio y las existencias.'
            );
            return;
        }

        $fotoNueva = null;
        try {
            $modelo = new Producto(Database::connect());
            $anterior = $id === null ? null : $modelo->obtenerPorId($id);
            if ($id !== null && !$anterior) {
                throw new InvalidArgumentException('El producto no existe.');
            }
            $formulario['imagen'] = $anterior['imagen'] ?? null;
            $fotoNueva = FotoProducto::guardar($_FILES['foto'] ?? null);

            $datos = [
                'imagen' => $fotoNueva ?? ($anterior['imagen'] ?? null),
                'id_categoria' => $idCategoria,
                'nombre' => $formulario['nombre'],
                'descripcion' => $formulario['descripcion'],
                'precio' => number_format((float) $precio, 2, '.', ''),
                'activo' => $formulario['activo'],
            ];

            if ($id === null) {
                $datos['existencias'] = $existencias;

                $modelo->crearDesdeAdmin(
                    $datos,
                    (int) $_SESSION['usuario']['id_usuario']
                );

                $_SESSION['mensaje_producto'] = 'Producto agregado.';
            } else {
                $modelo->actualizarDesdeAdmin($id, $datos);
                $_SESSION['mensaje_producto'] = 'Producto actualizado.';
            }

            if ($fotoNueva !== null) {
                FotoProducto::eliminar($anterior['imagen'] ?? null);
            }
            header('Location: ' . BASE_URL . '/admin/productos');
            exit;
        } catch (Throwable $e) {
            FotoProducto::eliminar($fotoNueva);
            error_log($e->getMessage());

            $this->mostrarFormulario(
                $formulario,
                $e instanceof InvalidArgumentException
                    ? $e->getMessage()
                    : 'No se pudo guardar el producto. Revisa sus datos y categoría. Si seleccionaste una foto, vuelve a seleccionarla.'
            );
        }
    }

    public function cambiarEstado(): void
    {
        if (!$this->autorizar()) {
            return;
        }

        if (!$this->csrfValido()) {
            $_SESSION['mensaje_producto'] = 'La solicitud expiró. Intenta de nuevo.';
            header('Location: ' . BASE_URL . '/admin/productos');
            exit;
        }

        $id = filter_var($_POST['id_producto'] ?? null, FILTER_VALIDATE_INT);
        $activo = filter_var($_POST['activo'] ?? null, FILTER_VALIDATE_INT);

        if (!$id || !in_array($activo, [0, 1], true)) {
            $_SESSION['mensaje_producto'] = 'Los datos del producto no son válidos.';
            header('Location: ' . BASE_URL . '/admin/productos');
            exit;
        }

        try {
            $modelo = new Producto(Database::connect());
            $modelo->cambiarEstado($id, $activo);

            $_SESSION['mensaje_producto'] = $activo
                ? 'Producto activado.'
                : 'Producto desactivado.';
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['mensaje_producto'] = 'No se pudo cambiar el estado.';
        }

        header('Location: ' . BASE_URL . '/admin/productos');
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

    private function csrfValido(): bool
    {
        return Request::csrfValido();
    }

    private function mostrarFormulario(
        array $formulario,
        ?string $error = null
    ): void {
        $categorias = [];
        $csrfToken = $_SESSION['csrf_token'] ?? '';
        $baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');

        try {
            $modelo = new Producto(Database::connect());
            $categorias = $modelo->listarCategoriasActivas();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'No se pudieron cargar las categorías.';
        }

        require __DIR__ . '/../views/admin/producto-formulario.php';
    }
}
