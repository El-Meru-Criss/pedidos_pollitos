<h1>Eliminar cliente</h1>

<p>
    ¿Estás seguro de que deseas eliminar al siguiente cliente?
</p>

<p>
    <strong><?= htmlspecialchars($cliente['nombre']) ?></strong>
</p>

<p>
    Teléfono:
    <?= htmlspecialchars($cliente['telefono'] ?? 'Sin teléfono') ?>
</p>

<form method="POST" action="index.php?modulo=clientes&accion=eliminar&id=<?= (int) $cliente['id'] ?>">

    <button type="submit">Confirmar eliminación</button>

    <a href="index.php?modulo=clientes">Cancelar</a>

</form>
