<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Este archivo solo se ejecuta desde la terminal.');
}

require_once __DIR__ . '/../app/core/Database.php';

function leerDato(string $mensaje): string
{
    echo $mensaje;
    return trim((string) fgets(STDIN));
}

$nombre = leerDato('Nombre del administrador: ');
$correo = strtolower(leerDato('Correo: '));
$password = leerDato('Contraseña: ');

if (
    $nombre === '' ||
    !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
    strlen($password) < 8
) {
    exit("Datos inválidos. Usa un correo válido y una contraseña de al menos 8 caracteres.\n");
}

try {
    $conexion = Database::connect();

    $buscarRol = $conexion->prepare(
        "SELECT id_rol FROM roles WHERE nombre = 'administrador' LIMIT 1"
    );
    $buscarRol->execute();
    $idRol = $buscarRol->fetchColumn();

    if (!$idRol) {
        exit("No se encontró el rol administrador en la tabla roles.\n");
    }

    $buscarCorreo = $conexion->prepare(
        'SELECT id_usuario FROM usuarios WHERE correo = :correo LIMIT 1'
    );
    $buscarCorreo->execute(['correo' => $correo]);

    if ($buscarCorreo->fetch()) {
        exit("Ese correo ya está registrado.\n");
    }

    $insertar = $conexion->prepare("
        INSERT INTO usuarios (id_rol, nombre, correo, password_hash)
        VALUES (:id_rol, :nombre, :correo, :password_hash)
    ");

    $insertar->execute([
        'id_rol' => $idRol,
        'nombre' => $nombre,
        'correo' => $correo,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);

    echo "Cuenta de administrador creada correctamente.\n";
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("No se pudo crear la cuenta. Revisa la conexión con MySQL.\n");
}