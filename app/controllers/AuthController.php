<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Request.php';
require_once __DIR__ . '/../models/Usuario.php';

class AuthController
{
    public function login(): void
    {
        $error = null;
        $csrfToken = $_SESSION['csrf_token'] ?? '';
        require __DIR__ . '/../views/auth/login.php';
    }

    public function registro(): void
    {
        $error = null;
        $csrfToken = $_SESSION['csrf_token'] ?? '';
        require __DIR__ . '/../views/auth/registro.php';
    }

    public function iniciar(): void
    {
        if (!$this->csrfValido()) {
            $this->mostrarLogin('La solicitud expiró. Intenta de nuevo.');
            return;
        }

        $correo = strtolower(trim(Request::postString('correo', '')));
        $password = Request::postString('password', '');

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || $password === '') {
            $this->mostrarLogin('Escribe un correo y una contraseña válidos.');
            return;
        }

        try {
            $modelo = new Usuario(Database::connect());
            $usuario = $modelo->buscarPorCorreo($correo);

            if (!$usuario || !password_verify($password, $usuario['password_hash'])) {
                $this->mostrarLogin('El correo o la contraseña son incorrectos.');
                return;
            }

            session_regenerate_id(true);

            $_SESSION['usuario'] = [
                'id_usuario' => (int) $usuario['id_usuario'],
                'nombre' => $usuario['nombre'],
                'correo' => $usuario['correo'],
                'rol' => $usuario['rol'],
            ];

            if ($usuario['rol'] === 'administrador') {
                $destino = '/admin';
            } else {
                $destino = $_SESSION['destino_login'] ?? '/catalogo';
                unset($_SESSION['destino_login']);

                if (!in_array($destino, ['/checkout', '/catalogo'], true)) {
                    $destino = '/catalogo';
                }
            }

            header('Location: ' . BASE_URL . $destino);
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->mostrarLogin('No se pudo iniciar sesión. Intenta más tarde.');
        }
    }

    public function registrar(): void
    {
        if (!$this->csrfValido()) {
            $this->mostrarRegistro('La solicitud expiró. Intenta de nuevo.');
            return;
        }

        $nombre = trim(Request::postString('nombre', ''));
        $correo = strtolower(trim(Request::postString('correo', '')));
        $password = Request::postString('password', '');
        $confirmacion = Request::postString('confirmar_password', '');

        if (
            $nombre === '' ||
            strlen($nombre) > 100 ||
            !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
            strlen($correo) > 150 ||
            strlen($password) < 8 ||
            $password !== $confirmacion
        ) {
            $this->mostrarRegistro(
                'Revisa tus datos. La contraseña debe tener al menos 8 caracteres y ambas deben coincidir.'
            );
            return;
        }

        try {
            $modelo = new Usuario(Database::connect());

            if ($modelo->buscarPorCorreo($correo)) {
                $this->mostrarRegistro('Ese correo ya está registrado.');
                return;
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $idUsuario = $modelo->crearCliente($nombre, $correo, $passwordHash);

            session_regenerate_id(true);

            $_SESSION['usuario'] = [
                'id_usuario' => $idUsuario,
                'nombre' => $nombre,
                'correo' => $correo,
                'rol' => 'cliente',
            ];

            $destino = $_SESSION['destino_login'] ?? '/catalogo';
            unset($_SESSION['destino_login']);

            if (!in_array($destino, ['/checkout', '/catalogo'], true)) {
                $destino = '/catalogo';
            }

            header('Location: ' . BASE_URL . $destino);
            exit;
            
        } catch (PDOException | RuntimeException $e) {
            error_log($e->getMessage());
            $this->mostrarRegistro('No se pudo crear la cuenta. Intenta más tarde.');
        }
    }

    public function cerrarSesion(): void
    {
        if (!$this->csrfValido()) {
            header('Location: ' . BASE_URL . '/');
            exit;
        }

        unset($_SESSION['usuario']);
        session_regenerate_id(true);

        header('Location: ' . BASE_URL . '/');
        exit;
    }

    private function csrfValido(): bool
    {
        return Request::csrfValido();
    }

    private function mostrarLogin(string $error): void
    {
        $csrfToken = $_SESSION['csrf_token'] ?? '';
        require __DIR__ . '/../views/auth/login.php';
    }

    private function mostrarRegistro(string $error): void
    {
        $csrfToken = $_SESSION['csrf_token'] ?? '';
        require __DIR__ . '/../views/auth/registro.php';
    }
}
