
<?php
$esEdicion = isset($cliente['id']);
$nombre = $cliente['nombre'] ?? '';
$telefono = $cliente['telefono'] ?? '';
?>

<div class="mb-3">
    <label for="nombre" class="form-label">
        Nombre <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        class="form-control"
        id="nombre"
        name="nombre"
        maxlength="150"
        value="<?= htmlspecialchars($nombre) ?>"
        placeholder="Nombre del cliente"
        required
    >
</div>

<div class="mb-3">
    <label for="telefono" class="form-label">
        Teléfono
    </label>

    <input
        type="text"
        class="form-control"
        id="telefono"
        name="telefono"
        maxlength="30"
        value="<?= htmlspecialchars($telefono) ?>"
        placeholder="Número de teléfono"
    >
</div>
