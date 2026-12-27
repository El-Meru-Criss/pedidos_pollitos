<?php

class Contenedor
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Listado general de pedidos con resumen de contenedores.
    public function obtenerPedidos(): array
    {
        $sql = "
            SELECT
                p.id AS pedido_id,
                c.nombre AS cliente,
                ca.fecha_llegada,
                p.cantidad_pollitos,

                COALESCE((
                    SELECT SUM(cp.cantidad_entregada)
                    FROM contenedores_pedido cp
                    INNER JOIN tipos_contenedor tc
                        ON tc.id = cp.tipo_contenedor_id
                    WHERE cp.pedido_id = p.id
                ), 0) AS total_entregado,

                COALESCE((
                    SELECT SUM(d.cantidad)
                    FROM devoluciones d
                    INNER JOIN contenedores_pedido cp
                        ON cp.id = d.contenedor_pedido_id
                    WHERE cp.pedido_id = p.id
                ), 0) AS total_devuelto

            FROM pedidos p
            INNER JOIN clientes c ON c.id = p.cliente_id
            INNER JOIN cargamentos ca ON ca.id = p.cargamento_id

            ORDER BY ca.fecha_llegada DESC, c.nombre ASC
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Obtener información completa de un pedido.
    public function obtenerDetalle(int $pedidoId): ?array
    {
        $sql = "
            SELECT
                p.id,
                p.cantidad_pollitos,
                c.nombre AS cliente,
                ca.fecha_llegada
            FROM pedidos p
            INNER JOIN clientes c ON c.id = p.cliente_id
            INNER JOIN cargamentos ca ON ca.id = p.cargamento_id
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
                cp.id,
                tc.nombre AS tipo,
                cp.cantidad_entregada,

                COALESCE(SUM(d.cantidad), 0) AS cantidad_devuelta,

                cp.cantidad_entregada -
                COALESCE(SUM(d.cantidad), 0) AS pendiente

            FROM contenedores_pedido cp

            INNER JOIN tipos_contenedor tc
                ON tc.id = cp.tipo_contenedor_id

            LEFT JOIN devoluciones d
                ON d.contenedor_pedido_id = cp.id

            WHERE cp.pedido_id = :pedido_id

            GROUP BY
                cp.id,
                tc.nombre,
                cp.cantidad_entregada

            ORDER BY tc.nombre ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['pedido_id' => $pedidoId]);

        $pedido['contenedores'] = $stmt->fetchAll();

        return $pedido;
    }

    // Obtener tipos disponibles.
    public function obtenerTipos(): array
    {
        $sql = "
            SELECT id, nombre
            FROM tipos_contenedor
            ORDER BY nombre ASC
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Registrar o actualizar la cantidad entregada.
    public function guardarEntrega(
        int $pedidoId,
        int $tipoId,
        int $cantidad
    ): bool {

        $this->pdo->beginTransaction();

        try {
            // Verificar que exista el pedido.
            $stmt = $this->pdo->prepare(
                "SELECT id FROM pedidos WHERE id = :id FOR UPDATE"
            );

            $stmt->execute(['id' => $pedidoId]);

            if (!$stmt->fetch()) {
                throw new RuntimeException('El pedido no existe.');
            }

            // Verificar que exista el tipo de contenedor.
            $stmt = $this->pdo->prepare(
                "SELECT id FROM tipos_contenedor WHERE id = :id"
            );

            $stmt->execute(['id' => $tipoId]);

            if (!$stmt->fetch()) {
                throw new RuntimeException('Tipo de contenedor inválido.');
            }

            // Buscar asignación existente.
            $sql = "
                SELECT id, cantidad_entregada
                FROM contenedores_pedido
                WHERE pedido_id = :pedido_id
                AND tipo_contenedor_id = :tipo_id
                FOR UPDATE
            ";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                'pedido_id' => $pedidoId,
                'tipo_id' => $tipoId
            ]);

            $registro = $stmt->fetch();

            if ($registro) {

                // Consultar devoluciones acumuladas.
                $stmt = $this->pdo->prepare("
                    SELECT COALESCE(SUM(cantidad), 0)
                    FROM devoluciones
                    WHERE contenedor_pedido_id = :id
                ");

                $stmt->execute(['id' => $registro['id']]);

                $devuelto = (int) $stmt->fetchColumn();

                if ($cantidad < $devuelto) {
                    throw new RuntimeException(
                        'La cantidad entregada no puede ser menor que la ya devuelta.'
                    );
                }

                $stmt = $this->pdo->prepare("
                    UPDATE contenedores_pedido
                    SET cantidad_entregada = :cantidad
                    WHERE id = :id
                ");

                $stmt->execute([
                    'cantidad' => $cantidad,
                    'id' => $registro['id']
                ]);

            } else {

                $stmt = $this->pdo->prepare("
                    INSERT INTO contenedores_pedido
                    (pedido_id, tipo_contenedor_id, cantidad_entregada)
                    VALUES (:pedido_id, :tipo_id, :cantidad)
                ");

                $stmt->execute([
                    'pedido_id' => $pedidoId,
                    'tipo_id' => $tipoId,
                    'cantidad' => $cantidad
                ]);
            }

            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    // Registrar una devolución parcial o completa.
    public function registrarDevolucion(
        int $contenedorPedidoId,
        int $cantidad
    ): bool {

        $this->pdo->beginTransaction();

        try {

            // Bloquear asignación para evitar devoluciones simultáneas.
            $stmt = $this->pdo->prepare("
                SELECT id, cantidad_entregada
                FROM contenedores_pedido
                WHERE id = :id
                FOR UPDATE
            ");

            $stmt->execute(['id' => $contenedorPedidoId]);

            $registro = $stmt->fetch();

            if (!$registro) {
                throw new RuntimeException(
                    'No existe este registro de contenedores.'
                );
            }

            // Calcular lo que ya se ha devuelto.
            $stmt = $this->pdo->prepare("
                SELECT COALESCE(SUM(cantidad), 0)
                FROM devoluciones
                WHERE contenedor_pedido_id = :id
            ");

            $stmt->execute(['id' => $contenedorPedidoId]);

            $devuelto = (int) $stmt->fetchColumn();

            $pendiente = (int) $registro['cantidad_entregada'] - $devuelto;

            if ($cantidad > $pendiente) {
                throw new RuntimeException(
                    'La devolución supera la cantidad pendiente.'
                );
            }

            $stmt = $this->pdo->prepare("
                INSERT INTO devoluciones
                (contenedor_pedido_id, cantidad)
                VALUES (:id, :cantidad)
            ");

            $stmt->execute([
                'id' => $contenedorPedidoId,
                'cantidad' => $cantidad
            ]);

            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }
}
