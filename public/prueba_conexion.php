<?php

require_once __DIR__ . '/../app/config/database.php';

echo "¡Conexión exitosa!<br>";

$stmt = $pdo->query("SELECT DATABASE() AS base_datos");

$resultado = $stmt->fetch();

echo "Base de datos: " . $resultado['base_datos'];
