<?php

require_once __DIR__ . '/../models/Cargamento.php';

class CargamentoController
{
    private Cargamento $modelo;

    public function __construct(PDO $pdo)
    {
        $this->modelo = new Cargamento($pdo);
    }

    public function index(): array
    {
        return $this->modelo->obtenerTodos();
    }

    public function guardar(): bool
    {
        $fecha = trim($_POST['fecha_llegada'] ?? '');

        if (!$this->validarFecha($fecha)) {
            return false;
        }

        return $this->modelo->crear($fecha);
    }

    public function editar(int $id): ?array
    {
        return $this->modelo->obtenerPorId($id);
    }

    public function actualizar(int $id): bool
    {
        $fecha = trim($_POST['fecha_llegada'] ?? '');

        if (!$this->validarFecha($fecha)) {
            return false;
        }

        return $this->modelo->actualizar($id, $fecha);
    }

    public function eliminar(int $id): bool
    {
        try {
            return $this->modelo->eliminar($id);
        } catch (PDOException $e) {
            error_log('Error al eliminar cargamento: ' . $e->getMessage());
            return false;
        }
    }

    private function validarFecha(string $fecha): bool
    {
        $formato = DateTime::createFromFormat('!Y-m-d', $fecha);

        return $formato !== false
            && $formato->format('Y-m-d') === $fecha;
    }
}
