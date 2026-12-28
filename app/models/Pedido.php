<?php

class Pedido
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }


	public function obtenerTodos(?int $cargamentoId = null): array
	{
	    $sql = "SELECT
	                p.*,
	                c.nombre AS cliente,
	                ca.fecha_llegada,
	                (
	                    SELECT SUM(p2.cantidad_pollitos)
	                    FROM pedidos p2
	                    WHERE p2.cargamento_id = p.cargamento_id
	                ) AS total_pollitos_cargamento
	            FROM pedidos p
	            INNER JOIN clientes c
	                ON p.cliente_id = c.id
	            INNER JOIN cargamentos ca
	                ON p.cargamento_id = ca.id";

	    if ($cargamentoId !== null) {
	        $sql .= " WHERE p.cargamento_id = :cargamento_id";
	    }

	    $sql .= " ORDER BY ca.fecha_llegada DESC, c.nombre ASC";

	    $stmt = $this->pdo->prepare($sql);

	    if ($cargamentoId !== null) {
	        $stmt->execute([
	            'cargamento_id' => $cargamentoId
	        ]);
	    } else {
	        $stmt->execute();
	    }

	    return $stmt->fetchAll();
	}



	public function obtenerPorId(int $id): ?array
	{
	    $sql = "SELECT
	                p.*,
	                c.nombre AS cliente,
	                ca.fecha_llegada
	            FROM pedidos p
	            INNER JOIN clientes c ON p.cliente_id = c.id
	            INNER JOIN cargamentos ca ON p.cargamento_id = ca.id
	            WHERE p.id = :id";

	    $stmt = $this->pdo->prepare($sql);
	    $stmt->execute(['id' => $id]);

	    $pedido = $stmt->fetch();

	    if (!$pedido) {
	        return null;
	    }

	    $sql = "SELECT id, descripcion
	            FROM productos_pedido
	            WHERE pedido_id = :pedido_id
	            ORDER BY id ASC";

	    $stmt = $this->pdo->prepare($sql);
	    $stmt->execute(['pedido_id' => $id]);

	    $pedido['productos'] = $stmt->fetchAll();

	    return $pedido;
	}


    public function crear(
        int $cargamentoId,
        int $clienteId,
        int $cantidadPollitos,
        array $productos
    ): bool {
        $this->pdo->beginTransaction();

        try {
            $sql = "INSERT INTO pedidos
                    (cargamento_id, cliente_id, cantidad_pollitos)
                    VALUES
                    (:cargamento_id, :cliente_id, :cantidad_pollitos)";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                'cargamento_id' => $cargamentoId,
                'cliente_id' => $clienteId,
                'cantidad_pollitos' => $cantidadPollitos
            ]);

            $pedidoId = (int) $this->pdo->lastInsertId();

            $this->guardarProductos($pedidoId, $productos);

            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function actualizar(
        int $id,
        int $cargamentoId,
        int $clienteId,
        int $cantidadPollitos,
        array $productos
    ): bool {
        $this->pdo->beginTransaction();

        try {
            $sql = "UPDATE pedidos
                    SET cargamento_id = :cargamento_id,
                        cliente_id = :cliente_id,
                        cantidad_pollitos = :cantidad_pollitos
                    WHERE id = :id";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                'id' => $id,
                'cargamento_id' => $cargamentoId,
                'cliente_id' => $clienteId,
                'cantidad_pollitos' => $cantidadPollitos
            ]);

            $stmt = $this->pdo->prepare(
                "DELETE FROM productos_pedido WHERE pedido_id = :id"
            );

            $stmt->execute(['id' => $id]);

            $this->guardarProductos($id, $productos);

            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    private function guardarProductos(int $pedidoId, array $productos): void
    {
        $sql = "INSERT INTO productos_pedido (pedido_id, descripcion)
                VALUES (:pedido_id, :descripcion)";

        $stmt = $this->pdo->prepare($sql);

        foreach ($productos as $producto) {
            if (!is_string($producto)) {
                continue;
            }

            $descripcion = trim($producto);

            if ($descripcion === '') {
                continue;
            }

            $stmt->execute([
                'pedido_id' => $pedidoId,
                'descripcion' => $descripcion
            ]);
        }
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM pedidos WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }
}
