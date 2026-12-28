<?php
$cargamentos = $datos['cargamentos'];
$pedidos = $datos['pedidos'];
$cargamentoSeleccionado = $datos['cargamentoSeleccionado'];
$clienteBuscado = $datos['clienteBuscado'];
?>

<h2>Historial de pedidos</h2>

<p>Consulta pedidos anteriores por cargamento o cliente.</p>

<form method="GET" action="index.php">

    <input type="hidden" name="modulo" value="historial">

    <div>
        <label for="cargamento_id">Cargamento:</label>

        <select name="cargamento_id" id="cargamento_id">
            <option value="">Todos los cargamentos</option>

            <?php foreach ($cargamentos as $cargamento): ?>
                <option
                    value="<?= (int) $cargamento['id'] ?>"
                    <?= $cargamentoSeleccionado === (int) $cargamento['id'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($cargamento['fecha_llegada']) ?>
                    (<?= (int) $cargamento['total_pedidos'] ?> pedidos)
                </option>
            <?php endforeach; ?>

        </select>
    </div>

    <div>
        <label for="cliente">Buscar cliente:</label>

        <input
            type="text"
            name="cliente"
            id="cliente"
            value="<?= htmlspecialchars($clienteBuscado) ?>"
            placeholder="Nombre del cliente"
        >
    </div>

    <button type="submit">Buscar</button>

    <a href="index.php?modulo=historial">Limpiar filtros</a>

</form>

<hr>

<h3>
    Resultados encontrados:
    <?= count($pedidos) ?>
</h3>

<?php if (empty($pedidos)): ?>

    <p>No se encontraron pedidos con esos criterios.</p>

<?php else: ?>

<?php
$totalPollitos = array_sum(
    array_column($pedidos, 'cantidad_pollitos')
);
?>

<h3>
    Total de pollitos:
    <?= number_format($totalPollitos, 0, ',', '.') ?>
</h3>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>Fecha del cargamento</th>
                <th>Cliente</th>
                
                <th>Pollitos</th>
                
                <th>Total abonos</th>
                <th>Detalle</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($pedidos as $pedido): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($pedido['fecha_llegada']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($pedido['cliente']) ?>
                    </td>

                    

                    <td>
                        <?= number_format((int) $pedido['cantidad_pollitos'], 0, ',', '.') ?>
                    </td>

                    

                    <td>
                        $<?= number_format((float) $pedido['total_abonos'], 2, ',', '.') ?>
                    </td>

                    <td>
                        <a href="index.php?modulo=historial&accion=detalle&id=<?= (int) $pedido['id'] ?>">
                            Ver detalle
                        </a>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>
