<?php

class Producto
{
    private $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    public function listarDisponibles(): array
    {
        $sql = "
            SELECT
                p.id_producto,
                p.nombre,
                p.descripcion,
                p.precio,
                p.existencias,
                p.imagen,
                c.nombre AS categoria
            FROM productos p
            INNER JOIN categorias c
                ON c.id_categoria = p.id_categoria
            WHERE p.activo = 1
              AND p.existencias > 0
              AND c.activa = 1
            ORDER BY p.nombre
        ";

        return $this->conexion->query($sql)->fetchAll();
    }

   public function obtenerPorId(int $id): ?array
    {
        $sql = "
            SELECT
                p.id_producto,
                p.id_categoria,
                p.nombre,
                p.descripcion,
                p.precio,
                p.existencias,
                p.imagen,
                p.activo,
                c.nombre AS categoria,
                c.activa AS categoria_activa
            FROM productos p
            INNER JOIN categorias c
                ON c.id_categoria = p.id_categoria
            WHERE p.id_producto = :id
            LIMIT 1
        ";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute(['id' => $id]);

        $producto = $consulta->fetch();

        return $producto ?: null;
    }

    public function listarTodos(): array
    {
        $sql = "
            SELECT
                p.id_producto,
                p.nombre,
                p.descripcion,
                p.precio,
                p.existencias,
                p.activo,
                c.nombre AS categoria
            FROM productos p
            INNER JOIN categorias c
                ON c.id_categoria = p.id_categoria
            ORDER BY p.nombre
        ";

        return $this->conexion->query($sql)->fetchAll();
    }

    public function listarCategoriasActivas(): array
    {
        $sql = "
            SELECT id_categoria, nombre
            FROM categorias
            WHERE activa = 1
            ORDER BY nombre
        ";

        return $this->conexion->query($sql)->fetchAll();
    }

    public function crearDesdeAdmin(array $datos, int $idUsuario): int
    {
        $this->conexion->beginTransaction();

        try {
            $categoria = $this->conexion->prepare("
                SELECT id_categoria
                FROM categorias
                WHERE id_categoria = :id_categoria
                AND activa = 1
                LIMIT 1
            ");
            $categoria->execute(['id_categoria' => $datos['id_categoria']]);

            if (!$categoria->fetch()) {
                throw new RuntimeException('La categoría seleccionada no está activa.');
            }

            $insertar = $this->conexion->prepare("
                INSERT INTO productos
                    (id_categoria, nombre, descripcion, precio, existencias, activo, imagen)
                VALUES
                    (:id_categoria, :nombre, :descripcion, :precio, :existencias, 1, :imagen)
            ");

            $insertar->execute([
                'id_categoria' => $datos['id_categoria'],
                'nombre' => $datos['nombre'],
                'descripcion' => $datos['descripcion'],
                'precio' => $datos['precio'],
                'existencias' => $datos['existencias'],
                'imagen' => $datos['imagen'] ?? null,
            ]);

            $idProducto = (int) $this->conexion->lastInsertId();

            if ($datos['existencias'] > 0) {
                $movimiento = $this->conexion->prepare("
                    INSERT INTO movimientos_inventario
                        (id_producto, id_usuario, tipo, cantidad, observacion)
                    VALUES
                        (:id_producto, :id_usuario, 'entrada', :cantidad, 'Stock inicial')
                ");

                $movimiento->execute([
                    'id_producto' => $idProducto,
                    'id_usuario' => $idUsuario,
                    'cantidad' => $datos['existencias'],
                ]);
            }

            $this->conexion->commit();

            return $idProducto;
        } catch (Throwable $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw $e;
        }
    }

    public function actualizarDesdeAdmin(int $id, array $datos): void
    {
        $sql = "
            UPDATE productos
            SET id_categoria = :id_categoria,
                nombre = :nombre,
                descripcion = :descripcion,
                precio = :precio,
                activo = :activo,
                imagen = :imagen
            WHERE id_producto = :id
        ";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            'id_categoria' => $datos['id_categoria'],
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'],
            'precio' => $datos['precio'],
            'activo' => $datos['activo'],
            'imagen' => $datos['imagen'] ?? null,
            'id' => $id,
        ]);
    }

    public function cambiarEstado(int $id, int $activo): void
    {
        $consulta = $this->conexion->prepare("
            UPDATE productos
            SET activo = :activo
            WHERE id_producto = :id
        ");

        $consulta->execute([
            'activo' => $activo,
            'id' => $id,
        ]);
    }

    public function agregarExistencias(
        int $idProducto,
        int $cantidad,
        int $idUsuario
    ): void {
        if ($cantidad < 1) {
            throw new RuntimeException('La cantidad debe ser mayor que cero.');
        }

        $this->conexion->beginTransaction();

        try {
            $buscar = $this->conexion->prepare("
                SELECT id_producto
                FROM productos
                WHERE id_producto = :id
                FOR UPDATE
            ");
            $buscar->execute(['id' => $idProducto]);

            if (!$buscar->fetch()) {
                throw new RuntimeException('El producto no existe.');
            }

            $actualizar = $this->conexion->prepare("
                UPDATE productos
                SET existencias = existencias + :cantidad
                WHERE id_producto = :id
            ");
            $actualizar->execute([
                'cantidad' => $cantidad,
                'id' => $idProducto,
            ]);

            $movimiento = $this->conexion->prepare("
                INSERT INTO movimientos_inventario
                    (id_producto, id_usuario, tipo, cantidad, observacion)
                VALUES
                    (:id_producto, :id_usuario, 'entrada', :cantidad, 'Reposición de inventario')
            ");
            $movimiento->execute([
                'id_producto' => $idProducto,
                'id_usuario' => $idUsuario,
                'cantidad' => $cantidad,
            ]);

            $this->conexion->commit();
        } catch (Throwable $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw $e;
        }
    }
}
