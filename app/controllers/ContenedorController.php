<?php

require_once __DIR__ . '/../models/Contenedor.php';

class ContenedorController
{
    private Contenedor $modelo;

    public function __construct(PDO $pdo)
    {
        $this->modelo = new Contenedor($pdo);
    }

    public function index(): array
    {
        return $this->modelo->obtenerPedidos();
    }

    public function detalle(int $pedidoId): ?array
    {
        return $this->modelo->obtenerDetalle($pedidoId);
    }

    public function tipos(): array
    {
        return $this->modelo->obtenerTipos();
    }

    public function guardarEntrega(): bool
    {
        $pedidoId = filter_var(
            $_POST['pedido_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $tipoId = filter_var(
            $_POST['tipo_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $cantidad = filter_var(
            $_POST['cantidad'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            $pedidoId === false || $pedidoId === null || $pedidoId < 1 ||
            $tipoId === false || $tipoId === null || $tipoId < 1 ||
            $cantidad === false || $cantidad === null || $cantidad < 1
        ) {
            return false;
        }

        try {
            return $this->modelo->guardarEntrega(
                $pedidoId,
                $tipoId,
                $cantidad
            );

        } catch (Throwable $e) {
            error_log('Error al guardar contenedores: ' . $e->getMessage());
            return false;
        }
    }

    public function registrarDevolucion(): bool
    {
        $registroId = filter_var(
            $_POST['contenedor_pedido_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $cantidad = filter_var(
            $_POST['cantidad'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            $registroId === false || $registroId === null || $registroId < 1 ||
            $cantidad === false || $cantidad === null || $cantidad < 1
        ) {
            return false;
        }

        try {
            return $this->modelo->registrarDevolucion(
                $registroId,
                $cantidad
            );

        } catch (Throwable $e) {
            error_log('Error al registrar devolución: ' . $e->getMessage());
            return false;
        }
    }
}
