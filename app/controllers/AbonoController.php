<?php

require_once __DIR__ . '/../models/Abono.php';

class AbonoController
{
    private Abono $modelo;

    public function __construct(PDO $pdo)
    {
        $this->modelo = new Abono($pdo);
    }

    public function index(): array
    {
        return $this->modelo->obtenerPedidos();
    }

    public function detalle(int $pedidoId): ?array
    {
        return $this->modelo->obtenerDetalle($pedidoId);
    }

    public function guardar(): bool
    {
        $pedidoId = filter_var(
            $_POST['pedido_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $cantidad = trim((string) ($_POST['cantidad'] ?? ''));

        if (
            $pedidoId === false ||
            $pedidoId === null ||
            $pedidoId < 1
        ) {
            return false;
        }

        // Aceptar números positivos con máximo dos decimales.
        // DECIMAL(15,2): máximo 13 dígitos enteros.
        if (!preg_match('/^\d{1,13}(\.\d{1,2})?$/', $cantidad)) {
            return false;
        }

        if ((float) $cantidad <= 0) {
            return false;
        }

        try {
            return $this->modelo->crear($pedidoId, $cantidad);

        } catch (Throwable $e) {
            error_log('Error al registrar abono: ' . $e->getMessage());
            return false;
        }
    }


// Obtener un abono para editarlo.
    public function obtenerAbono(int $id): ?array
    {
        return $this->modelo->obtenerAbono($id);
    }

    // Obtener pedidos disponibles para trasladar un abono.
    public function pedidosDisponibles(): array
    {
        return $this->modelo->obtenerPedidos();
    }

    // Actualizar un abono.

	public function actualizar(): bool
	{
	    $id = filter_var(
	        $_POST['abono_id'] ?? null,
	        FILTER_VALIDATE_INT
	    );

	    $cantidad = trim((string) ($_POST['cantidad'] ?? ''));

	    if (
	        $id === false ||
	        $id === null ||
	        $id < 1 ||
	        !preg_match('/^\d{1,13}(\.\d{1,2})?$/', $cantidad) ||
	        (float) $cantidad <= 0
	    ) {
	        return false;
	    }

	    try {
	        return $this->modelo->actualizar($id, $cantidad);

	    } catch (Throwable $e) {
	        error_log('Error al actualizar abono: ' . $e->getMessage());
	        return false;
	    }
	}

	// Eliminar un abono.
    public function eliminar(int $id): bool
    {
        try {
            return $this->modelo->eliminar($id);

        } catch (Throwable $e) {
            error_log('Error al eliminar abono: ' . $e->getMessage());
            return false;
        }
    }

}
