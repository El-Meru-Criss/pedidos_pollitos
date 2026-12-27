
<h1>Eliminar pedido</h1>

<?php if (!empty($error)): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<p>
    ¿Deseas eliminar este pedido?
</p>

<ul>
    <li>
        Cliente: <?= htmlspecialchars($pedido['cliente']) ?>
    </li>

    <li>
        Cargamento: <?= htmlspecialchars($pedido['fecha_llegada']) ?>
    </li>

    <li>
        Pollitos: <?= (int) $pedido['cantidad_pollitos'] ?>
    </li>
</ul>

<form method="POST" action="index.php?modulo=pedidos&accion=eliminar&id=<?= (int) $pedido['id'] ?>">

    <button type="submit">Confirmar eliminación</button>

    <a href="index.php?modulo=pedidos">Cancelar</a>

</form>
