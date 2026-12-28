<?php

class Inicio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Próximos cargamentos con resumen de pedidos y pollitos.
    public function obtenerProximosCargamentos(): array
    {
        $sql = "
            SELECT
                c.id,
                c.fecha_llegada,
                COUNT(p.id) AS total_pedidos,
                COALESCE(SUM(p.cantidad_pollitos), 0) AS total_pollitos
            FROM cargamentos c
            LEFT JOIN pedidos p
                ON p.cargamento_id = c.id
            WHERE c.fecha_llegada >= CURDATE()
            GROUP BY c.id, c.fecha_llegada
            ORDER BY c.fecha_llegada ASC
            LIMIT 5
        ";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Contenedores pendientes de devolución por tipo.
    public function obtenerContenedoresPendientes(): array
    {
        $sql = "
            SELECT
                tc.nombre AS tipo,
                SUM(
                    cp.cantidad_entregada -
                    COALESCE(d.total_devuelto, 0)
                ) AS pendiente
            FROM contenedores_pedido cp

            INNER JOIN tipos_contenedor tc
                ON tc.id = cp.tipo_contenedor_id

            LEFT JOIN (
                SELECT
                    contenedor_pedido_id,
                    SUM(cantidad) AS total_devuelto
                FROM devoluciones
                GROUP BY contenedor_pedido_id
            ) d ON d.contenedor_pedido_id = cp.id

            GROUP BY tc.id, tc.nombre

            HAVING pendiente > 0

            ORDER BY tc.nombre ASC
        ";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
