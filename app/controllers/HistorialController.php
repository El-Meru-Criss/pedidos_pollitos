<?php

require_once __DIR__ . '/../models/Historial.php';

class HistorialController
{
    private Historial $modelo;

    public function __construct(PDO $pdo)
    {
        $this->modelo = new Historial($pdo);
    }

    public function index(): array
    {
        $cargamentoId = filter_input(
            INPUT_GET,
            'cargamento_id',
            FILTER_VALIDATE_INT
        );

        if (!$cargamentoId || $cargamentoId < 1) {
            $cargamentoId = null;
        }

        $cliente = trim($_GET['cliente'] ?? '');

        return [
            'cargamentos' => $this->modelo->obtenerCargamentos(),
            'pedidos' => $this->modelo->buscarPedidos(
                $cargamentoId,
                $cliente
            ),
            'cargamentoSeleccionado' => $cargamentoId,
            'clienteBuscado' => $cliente
        ];
    }

    public function detalle(int $id): ?array
    {
        if ($id < 1) {
            return null;
        }

        return $this->modelo->obtenerDetallePedido($id);
    }
}
