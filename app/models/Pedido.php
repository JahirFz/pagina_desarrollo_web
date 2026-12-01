<?php

class Pedido
{
    private $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    public function crearDesdeCarrito(int $idUsuario, array $carrito): int
    {
        if (empty($carrito)) {
            throw new RuntimeException('El carrito está vacío.');
        }

        $this->conexion->beginTransaction();

        try {
            $consultaProducto = $this->conexion->prepare("
                SELECT
                    p.id_producto,
                    p.nombre,
                    p.precio,
                    p.existencias,
                    p.activo,
                    c.activa AS categoria_activa
                FROM productos p
                INNER JOIN categorias c
                    ON c.id_categoria = p.id_categoria
                WHERE p.id_producto = :id
                FOR UPDATE
            ");

            $lineas = [];
            $totalCentavos = 0;

            foreach ($carrito as $idProducto => $cantidad) {
                $idProducto = (int) $idProducto;
                $cantidad = (int) $cantidad;

                if ($idProducto < 1 || $cantidad < 1) {
                    throw new RuntimeException('Hay un artículo inválido en el carrito.');
                }

                $consultaProducto->execute(['id' => $idProducto]);
                $producto = $consultaProducto->fetch();

                if (
                    !$producto ||
                    (int) $producto['activo'] !== 1 ||
                    (int) $producto['categoria_activa'] !== 1 ||
                    (int) $producto['existencias'] < $cantidad
                ) {
                    throw new RuntimeException(
                        'El stock de uno de los productos cambió. Revisa tu carrito.'
                    );
                }

                $precioCentavos = (int) round((float) $producto['precio'] * 100);
                $subtotalCentavos = $precioCentavos * $cantidad;
                $totalCentavos += $subtotalCentavos;

                $lineas[] = [
                    'id_producto' => $idProducto,
                    'nombre' => $producto['nombre'],
                    'cantidad' => $cantidad,
                    'precio_unitario' => number_format($precioCentavos / 100, 2, '.', ''),
                    'subtotal' => number_format($subtotalCentavos / 100, 2, '.', ''),
                ];
            }

            $total = number_format($totalCentavos / 100, 2, '.', '');

            $insertarPedido = $this->conexion->prepare("
                INSERT INTO pedidos (id_usuario, total, estado)
                VALUES (:id_usuario, :total, 'confirmado')
            ");
            $insertarPedido->execute([
                'id_usuario' => $idUsuario,
                'total' => $total,
            ]);

            $idPedido = (int) $this->conexion->lastInsertId();

            $actualizarStock = $this->conexion->prepare("
                UPDATE productos
                SET existencias = existencias - :cantidad_restar
                WHERE id_producto = :id_producto
                  AND existencias >= :cantidad_validar
                  AND activo = 1
            ");

            $insertarDetalle = $this->conexion->prepare("
                INSERT INTO detalle_pedido
                    (id_pedido, id_producto, cantidad, precio_unitario, subtotal)
                VALUES
                    (:id_pedido, :id_producto, :cantidad, :precio_unitario, :subtotal)
            ");

            $insertarMovimiento = $this->conexion->prepare("
                INSERT INTO movimientos_inventario
                    (id_producto, id_usuario, id_pedido, tipo, cantidad, observacion)
                VALUES
                    (:id_producto, :id_usuario, :id_pedido, 'salida', :cantidad, 'Venta')
            ");

            foreach ($lineas as $linea) {
                $actualizarStock->execute([
                    'cantidad_restar' => $linea['cantidad'],
                    'id_producto' => $linea['id_producto'],
                    'cantidad_validar' => $linea['cantidad'],
                ]);

                if ($actualizarStock->rowCount() !== 1) {
                    throw new RuntimeException(
                        'No hay stock suficiente para completar el pedido.'
                    );
                }

                $insertarDetalle->execute([
                    'id_pedido' => $idPedido,
                    'id_producto' => $linea['id_producto'],
                    'cantidad' => $linea['cantidad'],
                    'precio_unitario' => $linea['precio_unitario'],
                    'subtotal' => $linea['subtotal'],
                ]);

                $insertarMovimiento->execute([
                    'id_producto' => $linea['id_producto'],
                    'id_usuario' => $idUsuario,
                    'id_pedido' => $idPedido,
                    'cantidad' => $linea['cantidad'],
                ]);
            }

            $insertarPago = $this->conexion->prepare("
                INSERT INTO pagos (id_pedido, monto, estado, referencia)
                VALUES (:id_pedido, :monto, 'aprobado', :referencia)
            ");
            $insertarPago->execute([
                'id_pedido' => $idPedido,
                'monto' => $total,
                'referencia' => 'PAG-' . $idPedido,
            ]);

            $this->conexion->commit();

            return $idPedido;
        } catch (Throwable $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw $e;
        }
    }

    public function obtenerParaUsuario(int $idPedido, int $idUsuario): ?array
    {
        $consultaPedido = $this->conexion->prepare("
            SELECT
                p.id_pedido,
                p.fecha,
                p.total,
                p.estado,
                pg.estado AS estado_pago
            FROM pedidos p
            LEFT JOIN pagos pg ON pg.id_pedido = p.id_pedido
            WHERE p.id_pedido = :id_pedido
              AND p.id_usuario = :id_usuario
            LIMIT 1
        ");

        $consultaPedido->execute([
            'id_pedido' => $idPedido,
            'id_usuario' => $idUsuario,
        ]);

        $pedido = $consultaPedido->fetch();

        if (!$pedido) {
            return null;
        }

        $consultaDetalle = $this->conexion->prepare("
            SELECT
                d.cantidad,
                d.precio_unitario,
                d.subtotal,
                pr.nombre
            FROM detalle_pedido d
            INNER JOIN productos pr ON pr.id_producto = d.id_producto
            WHERE d.id_pedido = :id_pedido
        ");

        $consultaDetalle->execute(['id_pedido' => $idPedido]);

        return [
            'pedido' => $pedido,
            'detalles' => $consultaDetalle->fetchAll(),
        ];
    }
}