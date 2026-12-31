
<div class="mb-4">
    <h2 class="h4 mb-1">Importar contactos</h2>
    <p class="text-muted mb-0">
        Añade clientes desde los contactos de tu teléfono.
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="d-flex align-items-start gap-3 mb-4">
            <div class="fs-3 text-primary">
                <i class="fa-solid fa-address-book"></i>
            </div>

            <div>
                <h3 class="h6 mb-1">Archivo de contactos VCF</h3>
                <p class="text-muted small mb-0">
                    Puedes compartir un único contacto desde tu agenda
                    o seleccionar un archivo con varios contactos.
                </p>
            </div>
        </div>

        <form
            action="index.php?modulo=clientes&accion=analizar"
            method="POST"
            enctype="multipart/form-data"
        >
            <div class="mb-3">
                <label for="archivo_vcf" class="form-label">
                    Seleccionar archivo
                </label>

                <input
                    type="file"
                    class="form-control"
                    name="archivo_vcf"
                    id="archivo_vcf"
                    accept=".vcf"
                    required
                >

                <div class="form-text">
                    Formato permitido: .vcf. Tamaño máximo: 2 MB.
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-magnifying-glass me-1"></i>
                    Leer contactos
                </button>

                <a href="index.php?modulo=clientes" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrow-left me-1"></i>
                    Volver a clientes
                </a>
            </div>
        </form>

    </div>
</div>
