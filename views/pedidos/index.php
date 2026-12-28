
<h1>Pedidos</h1>

<p>
    <a href="index.php?modulo=pedidos&accion=crear">
        Registrar pedido
    </a>
</p>

<form method="GET" action="index.php">

    <input type="hidden" name="modulo" value="pedidos">

    <label for="cargamento_id">Filtrar por cargamento:</label>

    <select name="cargamento_id" id="cargamento_id">

        <option value="">Todos los cargamentos</option>

        <?php foreach ($cargamentos as $cargamento): ?>

            <option
                value="<?= (int) $cargamento['id'] ?>"
                <?= ($filtroCargamento == $cargamento['id']) ? 'selected' : '' ?>
            >
                <?= htmlspecialchars($cargamento['fecha_llegada']) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <button type="submit">Filtrar</button>

    <a href="index.php?modulo=pedidos">Limpiar</a>

</form>

<hr>

<?php if (empty($pedidos)): ?>

    <p>No hay pedidos registrados.</p>

<?php else: ?>

<?php
$totalPollitos = 0;

foreach ($pedidos as $pedido) {
    $totalPollitos += (int) $pedido['cantidad_pollitos'];
}
?>

<h3>
    <?php if ($filtroCargamento): ?>
        Total de pollitos del cargamento:
    <?php else: ?>
        Total de pollitos de todos los cargamentos:
    <?php endif; ?>

    <?= number_format($totalPollitos, 0, ',', '.') ?>
</h3>

<table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>ID</th>
                <th>Cargamento</th>
                <th>Cliente</th>
                <th>Pollitos</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($pedidos as $pedido): ?>

                <tr>

                    <td><?= (int) $pedido['id'] ?></td>

                    <td>
                        <?= htmlspecialchars($pedido['fecha_llegada']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($pedido['cliente']) ?>
                    </td>

                    <td>
                        <?= (int) $pedido['cantidad_pollitos'] ?>
                    </td>

                    <td>
                        <a href="index.php?modulo=pedidos&accion=editar&id=<?= (int) $pedido['id'] ?>">
                            Editar
                        </a>

                        |

                        <a href="index.php?modulo=pedidos&accion=confirmar_eliminar&id=<?= (int) $pedido['id'] ?>">
                            Eliminar
                        </a>
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>
