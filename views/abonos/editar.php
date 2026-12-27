
<h1>Editar abono</h1>

<p>
    <a href="index.php?modulo=abonos&accion=detalle&id=<?= (int) $abono['pedido_id'] ?>">
        Volver al pedido
    </a>
</p>

<h2>Datos del abono</h2>

<p>
    Cliente actual:
    <?= htmlspecialchars($abono['cliente']) ?>
</p>

<p>
    Fecha del cargamento:
    <?= htmlspecialchars($abono['fecha_llegada']) ?>
</p>

<form
    method="POST"
    action="index.php?modulo=abonos&accion=actualizar&id=<?= (int) $abono['id'] ?>"
>

    <input
        type="hidden"
        name="abono_id"
        value="<?= (int) $abono['id'] ?>"
    >

    <label for="cantidad">Cantidad:</label>

    <input
        type="number"
        name="cantidad"
        id="cantidad"
        min="0.01"
        step="0.01"
        max="9999999999999.99"
        value="<?= htmlspecialchars((string) $abono['cantidad']) ?>"
        required
    >

    <br><br>

    <button type="submit">
        Guardar cambios
    </button>

</form>

<hr>

<h2>Eliminar abono</h2>

<p>
    Si este registro fue creado por equivocación, puedes eliminarlo.
</p>

<form
    method="POST"
    action="index.php?modulo=abonos&accion=eliminar&id=<?= (int) $abono['id'] ?>"
    onsubmit="return confirm('¿Estás seguro de eliminar este abono? Esta acción no se puede deshacer.');"
>

    <button type="submit">
        Eliminar abono
    </button>

</form>
