
<?php
$menu = [
    [
        'modulo' => 'inicio',
        'nombre' => 'Inicio',
        'icono' => 'fa-house'
    ],
    [
        'modulo' => 'clientes',
        'nombre' => 'Clientes',
        'icono' => 'fa-users'
    ],
    [
        'modulo' => 'cargamentos',
        'nombre' => 'Cargamentos',
        'icono' => 'fa-calendar-days'
    ],
    [
        'modulo' => 'pedidos',
        'nombre' => 'Pedidos',
        'icono' => 'fa-clipboard-list'
    ],
    [
        'modulo' => 'abonos',
        'nombre' => 'Abonos',
        'icono' => 'fa-wallet'
    ],
    [
        'modulo' => 'contenedores',
        'nombre' => 'Contenedores',
        'icono' => 'fa-box'
    ],
    [
        'modulo' => 'historial',
        'nombre' => 'Historial',
        'icono' => 'fa-clock-rotate-left'
    ],
    [
        'modulo' => 'notitas',
        'nombre' => 'Notitas',
        'icono' => 'fa-print'
    ]
];
?>

<aside class="pp-sidebar" id="ppSidebar">

    <!-- Identidad -->

    <!-- Navegación -->
    <div class="pp-sidebar-content">

        <div class="pp-sidebar-label">
            Menú principal
        </div>

        <nav class="pp-sidebar-nav">

            <?php foreach ($menu as $item): ?>

                <?php
                $activo = $modulo === $item['modulo'];
                ?>

                <a
                    href="index.php?modulo=<?= urlencode($item['modulo']) ?>"
                    class="pp-sidebar-link <?= $activo ? 'active' : '' ?>"
                    <?= $activo ? 'aria-current="page"' : '' ?>
                    title="<?= htmlspecialchars($item['nombre']) ?>"
                >

                    <i class="fa-solid <?= htmlspecialchars($item['icono']) ?>"></i>

                    <span class="pp-sidebar-link-text">
                        <?= htmlspecialchars($item['nombre']) ?>
                    </span>

                </a>

            <?php endforeach; ?>

        </nav>

    </div>

    <!-- Pie de navegación -->
    <div class="pp-sidebar-footer">

        <span>
            Sistema de gestión
        </span>

    </div>

</aside>
