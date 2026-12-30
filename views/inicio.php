<?php

$cargamentos = $resumen['cargamentos'];
$contenedores = $resumen['contenedores'];

$modulos = [
    [
        'nombre' => 'Clientes',
        'descripcion' => 'Administrar clientes y contactos',
        'icono' => 'fa-users',
        'url' => 'index.php?modulo=clientes'
    ],
    [
        'nombre' => 'Cargamentos',
        'descripcion' => 'Gestionar fechas de llegada',
        'icono' => 'fa-calendar-days',
        'url' => 'index.php?modulo=cargamentos'
    ],
    [
        'nombre' => 'Pedidos',
        'descripcion' => 'Registrar y consultar pedidos',
        'icono' => 'fa-clipboard-list',
        'url' => 'index.php?modulo=pedidos'
    ],
    [
        'nombre' => 'Abonos',
        'descripcion' => 'Consultar pagos de clientes',
        'icono' => 'fa-wallet',
        'url' => 'index.php?modulo=abonos'
    ],
    [
        'nombre' => 'Contenedores',
        'descripcion' => 'Gestionar entregas y devoluciones',
        'icono' => 'fa-box',
        'url' => 'index.php?modulo=contenedores'
    ],
    [
        'nombre' => 'Historial',
        'descripcion' => 'Consultar registros anteriores',
        'icono' => 'fa-clock-rotate-left',
        'url' => 'index.php?modulo=historial'
    ],
    [
        'nombre' => 'Notitas',
        'descripcion' => 'Preparar e imprimir pedidos',
        'icono' => 'fa-print',
        'url' => 'index.php?modulo=notitas'
    ]
];

?>

<!-- Bienvenida -->

<!-- Accesos a módulos -->


<!-- Accesos a módulos -->
<section class="mb-5">

    <div class="pp-section-heading">
        <div>
            <h2>Módulos del sistema</h2>
            <p>Accede rápidamente a las diferentes operaciones.</p>
        </div>
    </div>

    <div class="row g-3">

        <?php foreach ($modulos as $item): ?>

            <div class="col-6 col-md-4 col-xl-3">

                <a href="<?= htmlspecialchars($item['url']) ?>"
                   class="text-decoration-none text-dark">

                    <div class="card h-100 text-center pp-module-card">

                        <div class="card-body d-flex flex-column align-items-center justify-content-center">

                            <i class="fa-solid <?= htmlspecialchars($item['icono']) ?> pp-module-icon"></i>

                            <p class="card-text text-muted mb-0">
                                <?= htmlspecialchars($item['descripcion']) ?>
                            </p>

                        </div>

                        <div class="card-footer bg-white">
                            <h5 class="card-title mb-0">
                                <?= htmlspecialchars($item['nombre']) ?>
                            </h5>
                        </div>

                    </div>

                </a>

            </div>

        <?php endforeach; ?>

    </div>

</section>




<!-- Resumen operativo -->
<section class="mb-5">

    <div class="pp-section-heading">
        <div>
            <h2>Resumen operativo</h2>
            <p>Información de próximos cargamentos y contenedores pendientes.</p>
        </div>
    </div>

    <div class="row g-3">

        <!-- Próximos cargamentos -->
	<div class="col-12 col-xl-6">

	    <div class="card h-100">

	        <div class="card-header bg-white py-3">
	            <h5 class="mb-0">
	                <i class="fa-solid fa-calendar-days me-2 pp-icon-primary"></i>
	                Próximo cargamento
	            </h5>
	        </div>

	        <div class="card-body">

	            <?php if (empty($cargamentos)): ?>

	                <div class="text-center text-muted py-4">
	                    No hay próximos cargamentos registrados.
	                </div>

	            <?php else: ?>

	                <?php $cargamento = $cargamentos[0]; ?>

	                <div class="text-center mb-4">

	                    <div class="text-muted small">Fecha de llegada</div>

	                    <h2 class="display-5 fw-bold pp-text-primary mb-0">
	                        <?= htmlspecialchars($cargamento['fecha_llegada']) ?>
	                    </h2>

	                    <span class="text-muted small">Información del cargamento</span>

	                </div>

	                <div class="row text-center g-3">

	                    <div class="col-6 border-end">
	                        <div class="text-muted small mb-2">Pedidos</div>
	                        <h3 class="pp-text-primary mb-0">
	                            <?= (int)$cargamento['total_pedidos'] ?>
	                        </h3>
	                    </div>

	                    <div class="col-6">
	                        <div class="text-muted small mb-2">Pollitos</div>
	                        <h3 class="pp-text-primary mb-0">
	                            <?= (int)$cargamento['total_pollitos'] ?>
	                        </h3>
	                    </div>

	                </div>

	            <?php endif; ?>

	        </div>

	        <div class="card-footer bg-white">
	            <a href="index.php?modulo=pedidos" class="btn btn-primary w-100">
	                <i class="fa-solid fa-arrow-right me-1"></i>
	                Ver pedidos
	            </a>
	        </div>

	    </div>

	</div>


        <!-- Contenedores pendientes -->
        <div class="col-12 col-xl-6">

            <div class="card h-100">

                <div class="card-header bg-white py-3">

                    <h5 class="mb-0">
                        <i class="fa-solid fa-box me-2 pp-icon-primary"></i>
                        Contenedores pendientes
                    </h5>

                </div>

                <div class="card-body">

                    <div class="text-center mb-4">

                        <div class="text-muted small">
                            Total pendiente de devolución
                        </div>

                        <h2 class="display-5 fw-bold pp-text-primary mb-0">

                            <?= number_format(
                                (int) $resumen['total_contenedores'],
                                0,
                                ',',
                                '.'
                            ) ?>

                        </h2>

                        <span class="text-muted small">
                            Contenedores
                        </span>

                    </div>

                    <div class="row text-center g-3">

                        <?php
                        $cantidadesContenedores = [
                            'GUACAL' => 0,
                            'CANASTILLA' => 0
                        ];

                        foreach ($contenedores as $contenedor) {

                            $tipo = strtoupper($contenedor['tipo']);

                            if (array_key_exists($tipo, $cantidadesContenedores)) {
                                $cantidadesContenedores[$tipo] =
                                    (int) $contenedor['pendiente'];
                            }

                        }
                        ?>

                        <div class="col-6 border-end">

                            <div class="text-muted small mb-2">
                                Guacales
                            </div>

                            <h3 class="pp-text-primary mb-0">
                                <?= number_format(
                                    $cantidadesContenedores['GUACAL'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </h3>

                        </div>

                        <div class="col-6">

                            <div class="text-muted small mb-2">
                                Canastillas
                            </div>

                            <h3 class="pp-text-primary mb-0">
                                <?= number_format(
                                    $cantidadesContenedores['CANASTILLA'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </h3>

                        </div>

                    </div>

                </div>

                <div class="card-footer bg-white">

                    <a href="index.php?modulo=contenedores"
                       class="btn btn-primary w-100">

                        <i class="fa-solid fa-arrow-right me-1"></i>
                        Consultar contenedores

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

