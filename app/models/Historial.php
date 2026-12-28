<?php

class Historial
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Obtener todos los cargamentos que tienen pedidos.
     */
    public function obtenerCargamentos(): array
    {
        $sql = "
            SELECT
                c.id,
                c.fecha_llegada,
                COUNT(p.id) AS total_pedidos
            FROM cargamentos c
            INNER JOIN pedidos p
                ON p.cargamento_id = c.id
            GROUP BY c.id, c.fecha_llegada
            ORDER BY c.fecha_llegada DESC
        ";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Buscar pedidos por cargamento y/o nombre de cliente.
     */
    public function buscarPedidos(
        ?int $cargamentoId = null,
        string $cliente = ''
    ): array {
        $sql = "
            SELECT
                p.id,
                p.cantidad_pollitos,
                c.id AS cargamento_id,
                c.fecha_llegada,
                cl.nombre AS cliente,
                cl.telefono,
                COALESCE(
                    (SELECT SUM(a.cantidad)
                     FROM abonos a
                     WHERE a.pedido_id = p.id),
                    0
                ) AS total_abonos,
                (
                    SELECT COUNT(*)
                    FROM productos_pedido pp
                    WHERE pp.pedido_id = p.id
                ) AS total_productos
            FROM pedidos p
            INNER JOIN clientes cl
                ON cl.id = p.cliente_id
            INNER JOIN cargamentos c
                ON c.id = p.cargamento_id
            WHERE 1 = 1
        ";

        $parametros = [];

        if ($cargamentoId !== null && $cargamentoId > 0) {
            $sql .= " AND c.id = :cargamento_id";
            $parametros['cargamento_id'] = $cargamentoId;
        }

        if ($cliente !== '') {
            $sql .= " AND cl.nombre LIKE :cliente";
            $parametros['cliente'] = '%' . $cliente . '%';
        }

        $sql .= "
            ORDER BY
                c.fecha_llegada DESC,
                cl.nombre ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener el detalle completo de un pedido.
     */
    public function obtenerDetallePedido(int $pedidoId): ?array
    {
        $sql = "
            SELECT
                p.id,
                p.cantidad_pollitos,
                cl.nombre AS cliente,
                cl.telefono,
                c.fecha_llegada
            FROM pedidos p
            INNER JOIN clientes cl
                ON cl.id = p.cliente_id
            INNER JOIN cargamentos c
                ON c.id = p.cargamento_id
            WHERE p.id = :id
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $pedidoId]);

        $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$pedido) {
            return null;
        }

        // Productos del pedido.
        $sqlProductos = "
            SELECT descripcion
            FROM productos_pedido
            WHERE pedido_id = :id
            ORDER BY id ASC
        ";

        $stmt = $this->pdo->prepare($sqlProductos);
        $stmt->execute(['id' => $pedidoId]);

        $pedido['productos'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Abonos del pedido.
        $sqlAbonos = "
            SELECT id, cantidad, fecha
            FROM abonos
            WHERE pedido_id = :id
            ORDER BY fecha ASC, id ASC
        ";

        $stmt = $this->pdo->prepare($sqlAbonos);
        $stmt->execute(['id' => $pedidoId]);

        $pedido['abonos'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $pedido['total_abonos'] = array_sum(
            array_column($pedido['abonos'], 'cantidad')
        );

        return $pedido;
    }
}
