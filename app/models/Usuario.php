<?php

class Usuario
{
    private $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    public function buscarPorCorreo(string $correo): ?array
    {
        $sql = "
            SELECT
                u.id_usuario,
                u.nombre,
                u.correo,
                u.password_hash,
                r.nombre AS rol
            FROM usuarios u
            INNER JOIN roles r ON r.id_rol = u.id_rol
            WHERE u.correo = :correo
              AND u.activo = 1
            LIMIT 1
        ";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute(['correo' => $correo]);

        $usuario = $consulta->fetch();

        return $usuario ?: null;
    }

    public function crearCliente(
        string $nombre,
        string $correo,
        string $passwordHash
    ): int {
        $consultaRol = $this->conexion->prepare(
            "SELECT id_rol FROM roles WHERE nombre = 'cliente' LIMIT 1"
        );
        $consultaRol->execute();
        $idRol = $consultaRol->fetchColumn();

        if (!$idRol) {
            throw new RuntimeException('No existe el rol cliente.');
        }

        $sql = "
            INSERT INTO usuarios (id_rol, nombre, correo, password_hash)
            VALUES (:id_rol, :nombre, :correo, :password_hash)
        ";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            'id_rol' => $idRol,
            'nombre' => $nombre,
            'correo' => $correo,
            'password_hash' => $passwordHash,
        ]);

        return (int) $this->conexion->lastInsertId();
    }
}