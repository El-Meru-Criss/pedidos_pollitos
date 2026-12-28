<h2>Contactos encontrados</h2>

<p>
    Revisa la lista y marca únicamente los contactos que
    deseas registrar como clientes.
</p>

<?php
$contactos = $resultadoImportacion['contactos'] ?? [];
?>

<?php if (empty($contactos)): ?>

    <p>No hay contactos para mostrar.</p>

<?php else: ?>

    <form
        action="index.php?modulo=clientes&accion=confirmar_importacion"
        method="POST"
    >
        <input
            type="hidden"
            name="contactos_json"
            value="<?= htmlspecialchars(
                json_encode($contactos, JSON_UNESCAPED_UNICODE),
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >

        <table border="1" cellpadding="8" cellspacing="0">

            <thead>
                <tr>
                    <th>Importar</th>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($contactos as $i => $contacto): ?>

                    <tr>
                        <td>
                            <input
                                type="checkbox"
                                name="seleccionados[]"
                                value="<?= (int) $i ?>"
                                <?= $contacto['duplicado'] ? 'disabled' : 'checked' ?>
                            >
                        </td>

                        <td>
                            <?= htmlspecialchars($contacto['nombre']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($contacto['telefono']) ?>
                        </td>

                        <td>
                            <?php if ($contacto['duplicado']): ?>
                                Ya registrado
                            <?php else: ?>
                                Nuevo contacto
                            <?php endif; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <p>
            Los contactos que ya existen aparecen desmarcados
            y no se pueden seleccionar.
        </p>

        <button type="submit">
            Importar seleccionados
        </button>

    </form>

<?php endif; ?>

<p>
    <a href="index.php?modulo=clientes&accion=importar">
        Volver
    </a>
</p>
