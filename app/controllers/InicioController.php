<?php

require_once __DIR__ . '/../models/Inicio.php';

class InicioController
{
    private Inicio $modelo;

    public function __construct(PDO $pdo)
    {
        $this->modelo = new Inicio($pdo);
    }

    public function index(): array
    {
        $cargamentos = $this->modelo->obtenerProximosCargamentos();
        $contenedores = $this->modelo->obtenerContenedoresPendientes();

        $totalPollitos = 0;
        $totalPedidos = 0;

        foreach ($cargamentos as $cargamento) {
            $totalPollitos += (int) $cargamento['total_pollitos'];
            $totalPedidos += (int) $cargamento['total_pedidos'];
        }

        $totalContenedores = 0;

        foreach ($contenedores as $contenedor) {
            $totalContenedores += (int) $contenedor['pendiente'];
        }

        return [
            'cargamentos' => $cargamentos,
            'contenedores' => $contenedores,
            'total_pollitos' => $totalPollitos,
            'total_pedidos' => $totalPedidos,
            'total_contenedores' => $totalContenedores
        ];
    }
}
