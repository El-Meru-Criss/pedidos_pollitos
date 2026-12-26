<?php

class Cliente
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Obtener todos los clientes
    public function obtenerTodos(): array
    {
        $sql = "SELECT * FROM clientes ORDER BY nombre ASC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    // Obtener un cliente por su ID
    public function obtenerPorId(int $id): ?array
    {
        $sql = "SELECT * FROM clientes WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $cliente = $stmt->fetch();

        return $cliente ?: null;
    }

    // Registrar un cliente
    public function crear(string $nombre, ?string $telefono): bool
    {
        $sql = "INSERT INTO clientes (nombre, telefono)
                VALUES (:nombre, :telefono)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'nombre' => $nombre,
            'telefono' => $telefono
        ]);
    }

    // Actualizar un cliente
    public function actualizar(
        int $id,
        string $nombre,
        ?string $telefono
    ): bool {

        $sql = "UPDATE clientes
                SET nombre = :nombre,
                    telefono = :telefono
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'nombre' => $nombre,
            'telefono' => $telefono
        ]);
    }

    // Eliminar un cliente
    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM clientes WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }
}
