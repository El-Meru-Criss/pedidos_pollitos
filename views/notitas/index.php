
<h1>Imprimir notitas</h1>

<p>Selecciona el cargamento para generar las notitas de sus pedidos.</p>

<?php if (empty($cargamentos)): ?>

    <p>No hay cargamentos con pedidos registrados.</p>

<?php else: ?>

    <form
        method="GET"
        action="index.php"
        target="_blank"
    >

        <input type="hidden" name="modulo" value="notitas">
        <input type="hidden" name="accion" value="generar">

        <label for="cargamento_id">Cargamento:</label>

        <select
            name="cargamento_id"
            id="cargamento_id"
            required
        >

            <option value="">Seleccionar cargamento</option>

            <?php foreach ($cargamentos as $cargamento): ?>

                <option value="<?= (int) $cargamento['id'] ?>">

                    <?= htmlspecialchars($cargamento['fecha_llegada']) ?>

                    (<?= (int) $cargamento['total_pedidos'] ?> pedidos)

                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">
            Generar PDF
        </button>

    </form>

<?php endif; ?>
