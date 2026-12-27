
<h1>Registrar pedido</h1>

<?php if (!empty($error)): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="index.php?modulo=pedidos&accion=guardar">

    <p>
        <label for="cargamento_id">Cargamento:</label><br>

        <select name="cargamento_id" id="cargamento_id" required>

            <option value="">Seleccionar cargamento</option>

            <?php foreach ($cargamentos as $cargamento): ?>

                <option
                    value="<?= (int) $cargamento['id'] ?>"
                    <?= (($pedido['cargamento_id'] ?? '') == $cargamento['id']) ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($cargamento['fecha_llegada']) ?>
                </option>

            <?php endforeach; ?>

        </select>
    </p>

    <p>
        <label for="cliente_id">Cliente:</label><br>

        <select name="cliente_id" id="cliente_id" required>

            <option value="">Seleccionar cliente</option>

            <?php foreach ($clientes as $cliente): ?>

                <option
                    value="<?= (int) $cliente['id'] ?>"
                    <?= (($pedido['cliente_id'] ?? '') == $cliente['id']) ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($cliente['nombre']) ?>
                </option>

            <?php endforeach; ?>

        </select>
    </p>

    <p>
        <label for="cantidad_pollitos">Cantidad de pollitos:</label><br>

        <input
            type="number"
            id="cantidad_pollitos"
            name="cantidad_pollitos"
            min="1"
            step="1"
            value="<?= htmlspecialchars((string) ($pedido['cantidad_pollitos'] ?? '')) ?>"
            required
        >
    </p>

    <hr>

    <h3>Productos adicionales</h3>

    <div id="productos">

        <?php foreach (($pedido['productos'] ?? ['']) as $producto): ?>

            <p>
                <input
                    type="text"
                    name="productos[]"
                    maxlength="255"
                    placeholder="Ej. 2 kg de cuido"
                    value="<?= htmlspecialchars(is_string($producto) ? $producto : '') ?>"
                >

                <button type="button" onclick="this.parentElement.remove()">
                    Quitar
                </button>
            </p>

        <?php endforeach; ?>

    </div>

    <button type="button" id="agregar_producto">
        Agregar producto
    </button>

    <hr>

    <button type="submit">Guardar pedido</button>

    <a href="index.php?modulo=pedidos">Cancelar</a>

</form>

<script>
document.getElementById('agregar_producto').addEventListener('click', function () {

    const contenedor = document.getElementById('productos');

    const fila = document.createElement('p');

    const input = document.createElement('input');
    input.type = 'text';
    input.name = 'productos[]';
    input.maxLength = 255;
    input.placeholder = 'Ej. 2 kg de cuido';

    const boton = document.createElement('button');
    boton.type = 'button';
    boton.textContent = 'Quitar';

    boton.addEventListener('click', function () {
        fila.remove();
    });

    fila.appendChild(input);
    fila.appendChild(boton);

    contenedor.appendChild(fila);

});
</script>
