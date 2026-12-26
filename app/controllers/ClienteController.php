<?php

require_once __DIR__ . '/../models/Cliente.php';

class ClienteController
{
    private Cliente $modelo;

    public function __construct(PDO $pdo)
    {
        $this->modelo = new Cliente($pdo);
    }

    // Mostrar todos los clientes
    public function index(): array
    {
        return $this->modelo->obtenerTodos();
    }

    // Mostrar formulario de creación
    public function crear(): void
    {
        // La vista se encargará del formulario
    }

    // Guardar un cliente
    public function guardar(): bool
    {
        $nombre = trim($_POST['nombre'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if ($nombre === '') {
            return false;
        }

        return $this->modelo->crear(
            $nombre,
            $telefono !== '' ? $telefono : null
        );
    }

    // Obtener datos para editar
    public function editar(int $id): ?array
    {
        return $this->modelo->obtenerPorId($id);
    }

    // Actualizar un cliente
    public function actualizar(int $id): bool
    {
        $nombre = trim($_POST['nombre'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if ($nombre === '') {
            return false;
        }

        return $this->modelo->actualizar(
            $id,
            $nombre,
            $telefono !== '' ? $telefono : null
        );
    }

    // Eliminar un cliente
	public function eliminar(int $id): bool
	{
	    try {
	        return $this->modelo->eliminar($id);
	    } catch (PDOException $e) {
	        error_log('Error al eliminar cliente: ' . $e->getMessage());

	        return false;
	    }
	}
}
