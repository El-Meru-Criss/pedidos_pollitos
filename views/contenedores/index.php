<h1>Contenedores</h1>

<p>Consulta los contenedores entregados y pendientes de devolución.</p>

<?php if (isset($_GET['resultado'])): ?>
    <?php if ($_GET['resultado'] === 'ok'): ?>
        <p>Operación realizada correctamente.</p>
    <?php elseif ($_GET['resultado'] === 'error'): ?>
        <p>No se pudo completar la operación. Verifica los datos.</p>
    <?php endif; ?>
<?php endif; ?>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>Cliente</th>
            <th>Fecha cargamento</th>
            <th>Pollitos</th>
            <th>Contenedores entregados</th>
            <th>Contenedores devueltos</th>
            <th>Pendientes</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

        <?php if (empty($pedidos)): ?>

            <tr>
                <td colspan="7">No hay pedidos registrados.</td>
            </tr>

        <?php else: ?>

            <?php foreach ($pedidos as $pedido): ?>

                <?php
                    $pendientes =
                        (int) $pedido['total_entregado']
                        - (int) $pedido['total_devuelto'];
                ?>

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
                        <?= (int) $pedido['total_entregado'] ?>
                    </td>

                    <td>
                        <?= (int) $pedido['total_devuelto'] ?>
                    </td>

                    <td>
                        <?= $pendientes ?>
                    </td>

                    <td>
                        <a href="index.php?modulo=contenedores&accion=detalle&id=<?= (int) $pedido['pedido_id'] ?>">
                            Detalle
                        </a>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </tbody>
</table>
