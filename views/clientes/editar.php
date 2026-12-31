
<div class="container-fluid px-0">

    <div class="mb-4">
        <h1 class="mb-1">Editar cliente</h1>
        <p class="text-muted mb-0">
            Modifica la información del cliente seleccionado.
        </p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <i class="fa-solid fa-user-pen me-2 pp-icon-primary"></i>
                Datos del cliente
            </h5>
        </div>

        <div class="card-body">

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php?modulo=clientes&accion=actualizar&id=<?= (int) $cliente['id'] ?>">

                <?php require __DIR__ . '/partials/formulario.php'; ?>

                <div class="d-flex flex-wrap gap-2 mt-4">

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        Guardar cambios
                    </button>

                    <a href="index.php?modulo=clientes" class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>
