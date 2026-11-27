<?php

class AdminController
{
    public function index(): void
    {
        if (empty($_SESSION['usuario'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        if (($_SESSION['usuario']['rol'] ?? '') !== 'administrador') {
            http_response_code(403);
            echo 'Acceso restringido.';
            return;
        }

        $usuario = $_SESSION['usuario'];
        $csrfToken = $_SESSION['csrf_token'] ?? '';
        $baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');

        require __DIR__ . '/../views/admin/index.php';
    }
}