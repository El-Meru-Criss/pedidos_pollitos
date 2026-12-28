<h2>Importar contactos</h2>

<p>
    Selecciona un archivo de contactos con extensión
    <strong>.vcf</strong>.
</p>

<p>
    Puedes subir un único contacto compartido desde la agenda
    o un archivo con varios contactos.
</p>

<?php if (!empty($error)): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form
    action="index.php?modulo=clientes&accion=analizar"
    method="POST"
    enctype="multipart/form-data"
>
    <div>
        <label for="archivo_vcf">Archivo de contactos:</label>

        <input
            type="file"
            name="archivo_vcf"
            id="archivo_vcf"
            accept=".vcf"
            required
        >
    </div>

    <p>
        Tamaño máximo: 2 MB.
    </p>

    <button type="submit">Leer contactos</button>
</form>

<p>
    <a href="index.php?modulo=clientes">
        Volver a clientes
    </a>
</p>
