<?php

class Abono
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Listar pedidos con su total abonado.
    public function obtenerPedidos(): array
    {
        $sql = "
            SELECT
                p.id AS pedido_id,
                c.nombre AS cliente,
                ca.fecha_llegada,
                p.cantidad_pollitos,
                COALESCE(SUM(a.cantidad), 0) AS total_abonado,
                COUNT(a.id) AS numero_abonos

            FROM pedidos p

            INNER JOIN clientes c
                ON c.id = p.cliente_id

            INNER JOIN cargamentos ca
                ON ca.id = p.cargamento_id

            LEFT JOIN abonos a
                ON a.pedido_id = p.id

            GROUP BY
                p.id,
                c.nombre,
                ca.fecha_llegada,
                p.cantidad_pollitos

            ORDER BY ca.fecha_llegada DESC, c.nombre ASC
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Obtener información de un pedido y sus abonos.
    public function obtenerDetalle(int $pedidoId): ?array
    {
        $sql = "
            SELECT
                p.id,
                p.cantidad_pollitos,
                c.nombre AS cliente,
                ca.fecha_llegada

            FROM pedidos p

            INNER JOIN clientes c
                ON c.id = p.cliente_id

            INNER JOIN cargamentos ca
                ON ca.id = p.cargamento_id

            WHERE p.id = :id
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $pedidoId]);

        $pedido = $stmt->fetch();

        if (!$pedido) {
            return null;
        }

        $sql = "
            SELECT
                id,
                cantidad,
                fecha

            FROM abonos

            WHERE pedido_id = :pedido_id

            ORDER BY fecha DESC, id DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['pedido_id' => $pedidoId]);

        $pedido['abonos'] = $stmt->fetchAll();

        $sql = "
            SELECT COALESCE(SUM(cantidad), 0)
            FROM abonos
            WHERE pedido_id = :pedido_id
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['pedido_id' => $pedidoId]);

        $pedido['total_abonado'] = $stmt->fetchColumn();

        return $pedido;
    }

    // Registrar un nuevo abono.
    public function crear(int $pedidoId, string $cantidad): bool
    {
        // Verificar que exista el pedido.
        $stmt = $this->pdo->prepare("
            SELECT id
            FROM pedidos
            WHERE id = :id
        ");

        $stmt->execute(['id' => $pedidoId]);

        if (!$stmt->fetch()) {
            throw new RuntimeException('El pedido no existe.');
        }

        $sql = "
            INSERT INTO abonos (pedido_id, cantidad)
            VALUES (:pedido_id, :cantidad)
        ";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'pedido_id' => $pedidoId,
            'cantidad' => $cantidad
        ]);
    }

// Obtener un abono específico para editarlo.
    public function obtenerAbono(int $id): ?array
    {
        $sql = "
            SELECT
                a.id,
                a.pedido_id,
                a.cantidad,
                a.fecha,
                c.nombre AS cliente,
                ca.fecha_llegada

            FROM abonos a

            INNER JOIN pedidos p ON p.id = a.pedido_id
            INNER JOIN clientes c ON c.id = p.cliente_id
            INNER JOIN cargamentos ca ON ca.id = p.cargamento_id

            WHERE a.id = :id
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $abono = $stmt->fetch();

        return $abono ?: null;
    }

// Actualizar cantidad o trasladar el abono a otro pedido.

	public function actualizar(int $id, string $cantidad): bool
	{
	    $sql = "
	        UPDATE abonos
	        SET cantidad = :cantidad
	        WHERE id = :id
	    ";

	    $stmt = $this->pdo->prepare($sql);

	    return $stmt->execute([
	        'cantidad' => $cantidad,
	        'id' => $id
	    ]);
	}

// Eliminar un abono.
    public function eliminar(int $id): bool
    {
        $stmt = $this->pdo->prepare("
            DELETE FROM abonos
            WHERE id = :id
        ");

        return $stmt->execute(['id' => $id]);
    }


}
