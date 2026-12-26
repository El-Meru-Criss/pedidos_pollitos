<h1>Registrar cargamento</h1>

<?php if (!empty($error)): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="index.php?modulo=cargamentos&accion=guardar">

    <p>
        <label for="fecha_llegada">Fecha de llegada:</label><br>
        <input
            type="date"
            id="fecha_llegada"
            name="fecha_llegada"
            value="<?= htmlspecialchars($fecha ?? '') ?>"
            required
        >
    </p>

    <button type="submit">Guardar cargamento</button>

    <a href="index.php?modulo=cargamentos">Cancelar</a>

</form>
