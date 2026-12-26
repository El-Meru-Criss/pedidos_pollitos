<h1>Editar cliente</h1>

<?php if (!empty($error)): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="index.php?modulo=clientes&accion=actualizar&id=<?= (int) $cliente['id'] ?>">

    <p>
        <label for="nombre">Nombre:</label><br>
        <input
            type="text"
            id="nombre"
            name="nombre"
            maxlength="150"
            value="<?= htmlspecialchars($cliente['nombre']) ?>"
            required
        >
    </p>

    <p>
        <label for="telefono">Teléfono:</label><br>
        <input
            type="text"
            id="telefono"
            name="telefono"
            maxlength="30"
            value="<?= htmlspecialchars($cliente['telefono'] ?? '') ?>"
        >
    </p>

    <button type="submit">Guardar cambios</button>

    <a href="index.php?modulo=clientes">Cancelar</a>

</form>
