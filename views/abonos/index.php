
<h1>Abonos</h1>

<p>Consulta los pagos registrados para cada pedido.</p>

<?php if (isset($_GET['resultado'])): ?>

    <?php if ($_GET['resultado'] === 'ok'): ?>
        <p>Abono registrado correctamente.</p>
    <?php elseif ($_GET['resultado'] === 'error'): ?>
        <p>No se pudo registrar el abono. Verifica los datos.</p>
    <?php endif; ?>

<?php endif; ?>

<table border="1" cellpadding="8">

    <thead>
        <tr>
            <th>Cliente</th>
            <th>Cargamento</th>
            <th>Pollitos</th>
            <th>Número de abonos</th>
            <th>Total abonado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

        <?php if (empty($pedidos)): ?>

            <tr>
                <td colspan="6">No hay pedidos registrados.</td>
            </tr>

        <?php else: ?>

            <?php foreach ($pedidos as $pedido): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($pedido['cliente']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($pedido['fecha_llegada']) ?>
                    </td>

                    <td>
                        <?= (int) $pedido['cantidad_pollitos'] ?>
                    </td>

                    <td>
                        <?= (int) $pedido['numero_abonos'] ?>
                    </td>

                    <td>
                        $<?= number_format(
                            (float) $pedido['total_abonado'],
                            2,
                            ',',
                            '.'
                        ) ?>
                    </td>

                    <td>
                        <a href="index.php?modulo=abonos&accion=detalle&id=<?= (int) $pedido['pedido_id'] ?>">
                            Ver abonos
                        </a>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </tbody>

</table>
