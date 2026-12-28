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


    // Buscar teléfonos que ya existen en la base de datos.
    public function obtenerTelefonosExistentes(): array
    {
        $sql = "SELECT telefono FROM clientes WHERE telefono IS NOT NULL AND telefono <> ''";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Importar varios clientes en una sola transacción.
    public function importarVarios(array $contactos): int
    {
        $existentes = $this->obtenerTelefonosExistentes();

        $normalizar = function (string $telefono): string {
            return preg_replace('/\D+/', '', $telefono);
        };

        $telefonosExistentes = [];

        foreach ($existentes as $telefono) {
            $normalizado = $normalizar((string) $telefono);

            if ($normalizado !== '') {
                $telefonosExistentes[$normalizado] = true;
            }
        }

        $insertados = 0;

        $this->pdo->beginTransaction();

        try {
            $sql = "INSERT INTO clientes (nombre, telefono)
                    VALUES (:nombre, :telefono)";

            $stmt = $this->pdo->prepare($sql);

            foreach ($contactos as $contacto) {
                $nombre = trim((string) ($contacto['nombre'] ?? ''));
                $telefono = trim((string) ($contacto['telefono'] ?? ''));

                if ($nombre === '' || $telefono === '') {
                    continue;
                }

                $normalizado = $normalizar($telefono);

                if ($normalizado === '') {
                    continue;
                }

                // Evitar duplicados existentes y dentro del mismo archivo.
                if (isset($telefonosExistentes[$normalizado])) {
                    continue;
                }

                $stmt->execute([
                    'nombre' => mb_substr($nombre, 0, 150),
                    'telefono' => mb_substr($telefono, 0, 30)
                ]);

                $telefonosExistentes[$normalizado] = true;
                $insertados++;
            }

            $this->pdo->commit();

            return $insertados;

        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }


}
