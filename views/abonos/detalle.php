
<h1>Abonos del pedido</h1>

<p>
    <a href="index.php?modulo=abonos">
        Volver al listado
    </a>
</p>

<?php if (isset($_GET['resultado'])): ?>

    <?php if ($_GET['resultado'] === 'ok'): ?>
        <p>Abono registrado correctamente.</p>
    <?php elseif ($_GET['resultado'] === 'error'): ?>
        <p>No se pudo registrar el abono. Verifica la cantidad.</p>
    <?php endif; ?>

<?php endif; ?>

<h2>Información del pedido</h2>

<ul>
    <li>
        Cliente:
        <?= htmlspecialchars($pedido['cliente']) ?>
    </li>

    <li>
        Cargamento:
        <?= htmlspecialchars($pedido['fecha_llegada']) ?>
    </li>

    <li>
        Pollitos:
        <?= (int) $pedido['cantidad_pollitos'] ?>
    </li>
</ul>

<hr>

<h2>Registrar nuevo abono</h2>

<form
    method="POST"
    action="index.php?modulo=abonos&accion=guardar&id=<?= (int) $pedido['id'] ?>"
>

    <input
        type="hidden"
        name="pedido_id"
        value="<?= (int) $pedido['id'] ?>"
    >

    <label for="cantidad">Cantidad del abono:</label>

    <input
        type="number"
        name="cantidad"
        id="cantidad"
        min="0.01"
        step="0.01"
        max="9999999999999.99"
        required
        placeholder="Ejemplo: 150000"
    >

    <button type="submit">
        Registrar abono
    </button>

</form>

<hr>

<h2>Historial de abonos</h2>

<?php if (empty($pedido['abonos'])): ?>

    <p>Este pedido todavía no tiene abonos registrados.</p>

<?php else: ?>

    <table border="1" cellpadding="8">

        <thead>
            <tr>
                <th>Fecha y hora</th>
                <th>Cantidad</th>
		<th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($pedido['abonos'] as $abono): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($abono['fecha']) ?>
                    </td>

                    <td>
                        $<?= number_format(
                            (float) $abono['cantidad'],
                            2,
                            ',',
                            '.'
                        ) ?>
                    </td>
			<td>
			    <a href="index.php?modulo=abonos&accion=editar_abono&id=<?= (int) $abono['id'] ?>">
			        Editar
			    </a>
			</td>
                </tr>

            <?php endforeach; ?>

        </tbody>

        <tfoot>
            <tr>
                <th colspan="2">Total abonado</th>

                <th>
                    $<?= number_format(
                        (float) $pedido['total_abonado'],
                        2,
                        ',',
                        '.'
                    ) ?>
                </th>
            </tr>
        </tfoot>

    </table>

<?php endif; ?>
