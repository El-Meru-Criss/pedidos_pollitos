<?php

require_once __DIR__ . '/../models/Pedido.php';
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../models/Cargamento.php';

class PedidoController
{
    private Pedido $modelo;
    private Cliente $clientes;
    private Cargamento $cargamentos;

    public function __construct(PDO $pdo)
    {
        $this->modelo = new Pedido($pdo);
        $this->clientes = new Cliente($pdo);
        $this->cargamentos = new Cargamento($pdo);
    }

    public function index(?int $cargamentoId = null): array
    {
        return $this->modelo->obtenerTodos($cargamentoId);
    }

    public function datosFormulario(): array
    {
        return [
            'clientes' => $this->clientes->obtenerTodos(),
            'cargamentos' => $this->cargamentos->obtenerTodos()
        ];
    }

    public function editar(int $id): ?array
    {
        return $this->modelo->obtenerPorId($id);
    }

    public function guardar(): bool
    {
        $datos = $this->validarDatos();

        if ($datos === null) {
            return false;
        }

        try {
            return $this->modelo->crear(
                $datos['cargamento_id'],
                $datos['cliente_id'],
                $datos['cantidad_pollitos'],
                $datos['productos']
            );
        } catch (PDOException $e) {
            error_log('Error al registrar pedido: ' . $e->getMessage());
            return false;
        }
    }

    public function actualizar(int $id): bool
    {
        $datos = $this->validarDatos();

        if ($datos === null) {
            return false;
        }

        try {
            return $this->modelo->actualizar(
                $id,
                $datos['cargamento_id'],
                $datos['cliente_id'],
                $datos['cantidad_pollitos'],
                $datos['productos']
            );
        } catch (PDOException $e) {
            error_log('Error al actualizar pedido: ' . $e->getMessage());
            return false;
        }
    }

    public function eliminar(int $id): bool
    {
        try {
            return $this->modelo->eliminar($id);
        } catch (PDOException $e) {
            error_log('Error al eliminar pedido: ' . $e->getMessage());
            return false;
        }
    }

    private function validarDatos(): ?array
    {
        $cargamentoId = filter_var(
            $_POST['cargamento_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $clienteId = filter_var(
            $_POST['cliente_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $cantidad = filter_var(
            $_POST['cantidad_pollitos'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            $cargamentoId === false || $cargamentoId === null || $cargamentoId < 1 ||
            $clienteId === false || $clienteId === null || $clienteId < 1 ||
            $cantidad === false || $cantidad === null || $cantidad < 1
        ) {
            return null;
        }

        $productos = $_POST['productos'] ?? [];

        if (!is_array($productos)) {
            return null;
        }

        foreach ($productos as $producto) {
            if (!is_string($producto) || strlen($producto) > 255) {
                return null;
            }
        }

        return [
            'cargamento_id' => $cargamentoId,
            'cliente_id' => $clienteId,
            'cantidad_pollitos' => $cantidad,
            'productos' => $productos
        ];
    }
}
