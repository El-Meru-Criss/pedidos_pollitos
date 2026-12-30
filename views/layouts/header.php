
<?php
$titulos = [
    'inicio'       => 'Panel principal',
    'clientes'     => 'Clientes',
    'cargamentos'  => 'Cargamentos',
    'pedidos'      => 'Pedidos',
    'abonos'       => 'Abonos',
    'contenedores' => 'Contenedores',
    'historial'    => 'Historial',
    'notitas'      => 'Imprimir notitas'
];

$tituloPagina = $titulos[$modulo] ?? 'Pedidos Pollitos';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($tituloPagina) ?> | Pedidos Pollitos</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="public/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="public/fontawesome/css/all.min.css">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="public/css/sweetalert2.min.css">

    <!-- Animate.css -->
    <link rel="stylesheet" href="public/css/animate.min.css">

    <!-- Estilos propios -->
    <link rel="stylesheet" href="public/css/main.css">
    <link rel="stylesheet" href="public/css/layout.css">
    <link rel="stylesheet" href="public/css/components.css">
	<?php if ($modulo === 'inicio'): ?>
	    <link rel="stylesheet" href="public/css/modules/inicio.css">
	<?php endif; ?>
</head>

<body>

<div class="pp-app">

    <?php require __DIR__ . '/sidebar.php'; ?>

    <!-- Fondo oscuro para navegación móvil -->
    <div class="pp-sidebar-backdrop" id="sidebarBackdrop"></div>

    <main class="pp-main" id="ppMain">

        <!-- Cabecera superior -->
        <header class="pp-topbar">

            <div class="d-flex align-items-center gap-3">

                <button
                    type="button"
                    class="btn btn-light"
                    id="sidebarToggle"
                    aria-label="Mostrar u ocultar menú"
                    aria-controls="ppSidebar"
                    aria-expanded="true"
                >
                    <i class="fa-solid fa-bars"></i>
                </button>

                <span class="pp-topbar-title">
                    <?= htmlspecialchars($tituloPagina) ?>
                </span>

            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small d-none d-sm-inline">
                    <i class="fa-solid fa-egg me-1"></i>
                    Pedidos Pollitos
                </span>
            </div>

        </header>

        <!-- Contenido de cada módulo -->
        <div class="pp-content">
