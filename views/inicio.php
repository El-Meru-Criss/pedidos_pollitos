<?php
$cargamentos = $resumen['cargamentos'];
$contenedores = $resumen['contenedores'];
?>

<h1>Panel principal</h1>

<p>Bienvenido al sistema de pedidos de pollitos.</p>

<hr>

<h2>Resumen de próximos cargamentos</h2>

<?php if (empty($cargamentos)): ?>

    <p>No hay cargamentos programados para hoy o fechas posteriores.</p>

<?php else: ?>

    <p>
        Se muestran los próximos
        <?= count($cargamentos) ?>
        cargamentos.
    </p>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>Fecha de llegada</th>
                <th>Pedidos</th>
                <th>Pollitos encargados</th>
                <th>Acción</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($cargamentos as $cargamento): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($cargamento['fecha_llegada']) ?>
                    </td>

                    <td>
                        <?= number_format((int) $cargamento['total_pedidos'], 0, ',', '.') ?>
                    </td>

                    <td>
                        <strong>
                            <?= number_format((int) $cargamento['total_pollitos'], 0, ',', '.') ?>
                        </strong>
                    </td>

                    <td>
                        <a href="index.php?modulo=pedidos&cargamento_id=<?= (int) $cargamento['id'] ?>">
                            Ver pedidos
                        </a>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>

<hr>

<h2>Contenedores pendientes de devolución</h2>

<p>
    Total pendiente:
    <strong>
        <?= number_format($resumen['total_contenedores'], 0, ',', '.') ?>
    </strong>
</p>

<?php if (empty($contenedores)): ?>

    <p>No hay contenedores pendientes de devolución.</p>

<?php else: ?>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>Tipo de contenedor</th>
                <th>Cantidad pendiente</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($contenedores as $contenedor): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($contenedor['tipo']) ?>
                    </td>

                    <td>
                        <?= number_format((int) $contenedor['pendiente'], 0, ',', '.') ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>

<p>
    <a href="index.php?modulo=contenedores">
        Consultar contenedores
    </a>
</p>

<hr>

<h2>Módulos del sistema</h2>

<ul>
    <li>
        <a href="index.php?modulo=clientes">Clientes</a>
    </li>

    <li>
        <a href="index.php?modulo=cargamentos">Cargamentos</a>
    </li>

    <li>
        <a href="index.php?modulo=pedidos">Pedidos</a>
    </li>

    <li>
        <a href="index.php?modulo=contenedores">Contenedores</a>
    </li>

    <li>
        <a href="index.php?modulo=abonos">Abonos</a>
    </li>

    <li>
        <a href="index.php?modulo=notitas">Imprimir notitas</a>
    </li>

    <li>
        <a href="index.php?modulo=historial">Historial</a>
    </li>
</ul>
