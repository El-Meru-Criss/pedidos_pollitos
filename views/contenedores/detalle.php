<h1>Contenedores del pedido</h1>

<p>
    <a href="index.php?modulo=contenedores">
        Volver al listado
    </a>
</p>

<?php if (isset($_GET['resultado'])): ?>

    <?php if ($_GET['resultado'] === 'ok'): ?>
        <p>Operación realizada correctamente.</p>
    <?php elseif ($_GET['resultado'] === 'error'): ?>
        <p>No se pudo completar la operación. Revisa las cantidades.</p>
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

<h2>Contenedores asignados</h2>

<?php if (empty($pedido['contenedores'])): ?>

    <p>Todavía no se han registrado contenedores para este pedido.</p>

<?php else: ?>

    <table border="1" cellpadding="8">

        <thead>
            <tr>
                <th>Tipo</th>
                <th>Entregados</th>
                <th>Devueltos</th>
                <th>Pendientes</th>
                <th>Registrar devolución</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($pedido['contenedores'] as $contenedor): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($contenedor['tipo']) ?>
                    </td>

                    <td>
                        <?= (int) $contenedor['cantidad_entregada'] ?>
                    </td>

                    <td>
                        <?= (int) $contenedor['cantidad_devuelta'] ?>
                    </td>

                    <td>
                        <?= (int) $contenedor['pendiente'] ?>
                    </td>

                    <td>

                        <?php if ((int) $contenedor['pendiente'] > 0): ?>

                            <form
                                method="POST"
                                action="index.php?modulo=contenedores&accion=devolver&id=<?= (int) $pedido['id'] ?>"
                            >

                                <input
                                    type="hidden"
                                    name="contenedor_pedido_id"
                                    value="<?= (int) $contenedor['id'] ?>"
                                >

                                <input
                                    type="number"
                                    name="cantidad"
                                    min="1"
                                    max="<?= (int) $contenedor['pendiente'] ?>"
                                    required
                                    placeholder="Cantidad"
                                >

                                <button type="submit">
                                    Devolver
                                </button>

                            </form>

                        <?php else: ?>

                            Completado

                        <?php endif; ?>

                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>

<hr>

<h2>Registrar contenedores entregados</h2>

<p>
    Puedes registrar una cantidad inicial o actualizar la cantidad entregada.
    Las devoluciones ya registradas se conservarán.
</p>

<form
    method="POST"
    action="index.php?modulo=contenedores&accion=guardar&id=<?= (int) $pedido['id'] ?>"
>

    <input
        type="hidden"
        name="pedido_id"
        value="<?= (int) $pedido['id'] ?>"
    >

    <label for="tipo_id">Tipo de contenedor:</label>

    <select name="tipo_id" id="tipo_id" required>

        <option value="">Seleccionar</option>

        <?php foreach ($tipos as $tipo): ?>

            <option value="<?= (int) $tipo['id'] ?>">
                <?= htmlspecialchars($tipo['nombre']) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <label for="cantidad">Cantidad entregada:</label>

    <input
        type="number"
        name="cantidad"
        id="cantidad"
        min="1"
        required
    >

    <button type="submit">
        Guardar entrega
    </button>

</form>
