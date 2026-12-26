<h1>Registrar cliente</h1>

<?php if (!empty($error)): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="index.php?modulo=clientes&accion=guardar">

    <p>
        <label for="nombre">Nombre:</label><br>
        <input
            type="text"
            id="nombre"
            name="nombre"
            maxlength="150"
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
        >
    </p>

    <button type="submit">Guardar cliente</button>

    <a href="index.php?modulo=clientes">Cancelar</a>

</form>
