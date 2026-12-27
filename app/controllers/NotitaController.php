<?php

require_once __DIR__ . '/../models/Notita.php';

class NotitaController
{
    private Notita $modelo;

    public function __construct(PDO $pdo)
    {
        $this->modelo = new Notita($pdo);
    }

    public function index(): array
    {
        return $this->modelo->obtenerCargamentos();
    }

    public function pedidos(int $cargamentoId): array
    {
        return $this->modelo->obtenerPedidos($cargamentoId);
    }
}
