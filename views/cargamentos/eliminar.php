<h1>Eliminar cargamento</h1>

<?php if (!empty($error)): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<p>
    ¿Deseas eliminar el cargamento del
    <strong><?= htmlspecialchars($cargamento['fecha_llegada']) ?></strong>?
</p>

<form method="POST" action="index.php?modulo=cargamentos&accion=eliminar&id=<?= (int) $cargamento['id'] ?>">

    <button type="submit">Confirmar eliminación</button>

    <a href="index.php?modulo=cargamentos">Cancelar</a>

</form>
