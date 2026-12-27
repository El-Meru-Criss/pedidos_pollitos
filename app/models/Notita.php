<?php

class Notita
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Obtener cargamentos que tienen pedidos.
    public function obtenerCargamentos(): array
    {
        $sql = "
            SELECT
                ca.id,
                ca.fecha_llegada,
                COUNT(p.id) AS total_pedidos

            FROM cargamentos ca

            INNER JOIN pedidos p
                ON p.cargamento_id = ca.id

            GROUP BY ca.id, ca.fecha_llegada

            ORDER BY ca.fecha_llegada DESC
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Obtener todos los pedidos de un cargamento.
    public function obtenerPedidos(int $cargamentoId): array
    {
        $sql = "
            SELECT
                p.id,
                p.cantidad_pollitos,
                c.nombre AS cliente,
                c.telefono

            FROM pedidos p

            INNER JOIN clientes c
                ON c.id = p.cliente_id

            WHERE p.cargamento_id = :cargamento_id

            ORDER BY c.nombre ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['cargamento_id' => $cargamentoId]);

        $pedidos = $stmt->fetchAll();

        if (empty($pedidos)) {
            return [];
        }

        // Obtener los productos de todos los pedidos.
        $sql = "
            SELECT
                pedido_id,
                descripcion

            FROM productos_pedido

            WHERE pedido_id IN (
                SELECT id
                FROM pedidos
                WHERE cargamento_id = :cargamento_id
            )

            ORDER BY id ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['cargamento_id' => $cargamentoId]);

        $productos = $stmt->fetchAll();

        // Obtener los abonos acumulados por pedido.
        $sql = "
            SELECT
                pedido_id,
                SUM(cantidad) AS total_abonado

            FROM abonos

            WHERE pedido_id IN (
                SELECT id
                FROM pedidos
                WHERE cargamento_id = :cargamento_id
            )

            GROUP BY pedido_id
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['cargamento_id' => $cargamentoId]);

        $abonos = $stmt->fetchAll();

        // Organizar productos por pedido.
        $productosPorPedido = [];

        foreach ($productos as $producto) {
            $productosPorPedido[$producto['pedido_id']][] =
                $producto['descripcion'];
        }

        // Organizar abonos por pedido.
        $abonosPorPedido = [];

        foreach ($abonos as $abono) {
            $abonosPorPedido[$abono['pedido_id']] =
                $abono['total_abonado'];
        }

        foreach ($pedidos as &$pedido) {
            $id = $pedido['id'];

            $pedido['productos'] =
                $productosPorPedido[$id] ?? [];

            $pedido['total_abonado'] =
                $abonosPorPedido[$id] ?? 0;
        }

        unset($pedido);

        return $pedidos;
    }
}
