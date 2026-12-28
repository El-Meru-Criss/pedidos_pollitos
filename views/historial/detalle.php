<?php
$totalAbonos = (float) $pedido['total_abonos'];
?>

<h2>Detalle del pedido</h2>

<p>
    <a href="index.php?modulo=historial">← Volver al historial</a>
</p>

<hr>

<h3>Información del cliente</h3>

<p>
    <strong>Cliente:</strong>
    <?= htmlspecialchars($pedido['cliente']) ?>
</p>

<p>
    <strong>Teléfono:</strong>
    <?= htmlspecialchars($pedido['telefono'] ?? 'No registrado') ?>
</p>

<h3>Información del pedido</h3>

<p>
    <strong>Fecha del cargamento:</strong>
    <?= htmlspecialchars($pedido['fecha_llegada']) ?>
</p>

<p>
    <strong>Cantidad de pollitos:</strong>
    <?= number_format((int) $pedido['cantidad_pollitos'], 0, ',', '.') ?>
</p>

<hr>

<h3>Productos adicionales</h3>

<?php if (empty($pedido['productos'])): ?>

    <p>Este pedido no tiene productos adicionales.</p>

<?php else: ?>

    <ul>
        <?php foreach ($pedido['productos'] as $producto): ?>
            <li>
                <?= htmlspecialchars($producto['descripcion']) ?>
            </li>
        <?php endforeach; ?>
    </ul>

<?php endif; ?>

<hr>

<h3>Historial de abonos</h3>

<?php if (empty($pedido['abonos'])): ?>

    <p>No hay abonos registrados para este pedido.</p>

<?php else: ?>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>Fecha</th>
                <th>Cantidad</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($pedido['abonos'] as $abono): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($abono['fecha']) ?>
                    </td>

                    <td>
                        $<?= number_format((float) $abono['cantidad'], 2, ',', '.') ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

        <tfoot>
            <tr>
                <th>Total abonado</th>
                <th>
                    $<?= number_format($totalAbonos, 2, ',', '.') ?>
                </th>
            </tr>
        </tfoot>

    </table>

<?php endif; ?>

<hr>

<p>
    <strong>Total de abonos:</strong>
    $<?= number_format($totalAbonos, 2, ',', '.') ?>
</p>

<p>
    <em>
        Esta información es de consulta. No se pueden modificar
        pedidos ni abonos desde el historial.
    </em>
</p>
