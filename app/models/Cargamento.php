<?php

class Cargamento
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Obtener todos los cargamentos
    public function obtenerTodos(): array
    {
        $sql = "SELECT * FROM cargamentos
                ORDER BY fecha_llegada DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Obtener un cargamento por ID
    public function obtenerPorId(int $id): ?array
    {
        $sql = "SELECT * FROM cargamentos WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $cargamento = $stmt->fetch();

        return $cargamento ?: null;
    }

    // Registrar un cargamento
    public function crear(string $fecha): bool
    {
        $sql = "INSERT INTO cargamentos (fecha_llegada)
                VALUES (:fecha)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'fecha' => $fecha
        ]);
    }

    // Actualizar un cargamento
    public function actualizar(int $id, string $fecha): bool
    {
        $sql = "UPDATE cargamentos
                SET fecha_llegada = :fecha
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'fecha' => $fecha
        ]);
    }

    // Eliminar un cargamento
    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM cargamentos WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }
}
