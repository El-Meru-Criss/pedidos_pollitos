<h1>Editar cargamento</h1>

<?php if (!empty($error)): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="index.php?modulo=cargamentos&accion=actualizar&id=<?= (int) $cargamento['id'] ?>">

    <p>
        <label for="fecha_llegada">Fecha de llegada:</label><br>
        <input
            type="date"
            id="fecha_llegada"
            name="fecha_llegada"
            value="<?= htmlspecialchars($cargamento['fecha_llegada']) ?>"
            required
        >
    </p>

    <button type="submit">Guardar cambios</button>

    <a href="index.php?modulo=cargamentos">Cancelar</a>

</form>
