
<div class="container-fluid px-0">

    <!-- Encabezado -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h1 class="mb-1">Clientes</h1>
            <p class="text-muted mb-0">
                Administra los clientes registrados y sus contactos.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">

            <a href="index.php?modulo=clientes&accion=importar"
               class="btn btn-outline-secondary">
                <i class="fa-solid fa-address-book me-1"></i>
                Importar contactos
            </a>

            <a href="index.php?modulo=clientes&accion=crear"
               class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i>
                Registrar cliente
            </a>

        </div>

    </div>

    <!-- Buscador -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="GET" action="index.php">

                <input type="hidden" name="modulo" value="clientes">

                <label for="buscar" class="form-label fw-semibold">
                    Buscar clientes
                </label>

                <div class="row g-2">

                    <div class="col-12 col-md">

                        <div class="input-group">

                            <span class="input-group-text bg-white">
                                <i class="fa-solid fa-magnifying-glass text-muted"></i>
                            </span>

                            <input
                                type="search"
                                class="form-control"
                                id="buscar"
                                name="buscar"
                                placeholder="Nombre o teléfono..."
                                value="<?= htmlspecialchars($busqueda) ?>"
                            >

                        </div>

                    </div>

                    <div class="col-12 col-md-auto">

                        <button type="submit" class="btn btn-primary w-100">
                            Buscar
                        </button>

                    </div>

                    <?php if ($busqueda !== ''): ?>

                        <div class="col-12 col-md-auto">

                            <a href="index.php?modulo=clientes"
                               class="btn btn-outline-secondary w-100">
                                <i class="fa-solid fa-xmark me-1"></i>
                                Limpiar
                            </a>

                        </div>

                    <?php endif; ?>

                </div>

            </form>

        </div>

    </div>

    <!-- Listado -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                <h5 class="mb-0">
                    <i class="fa-solid fa-users me-2 pp-icon-primary"></i>
                    Listado de clientes
                </h5>

                <span class="text-muted small">
                    <?= (int) $totalClientes ?>
                    <?= $totalClientes === 1 ? 'cliente encontrado' : 'clientes encontrados' ?>
                </span>

            </div>

        </div>

        <?php if (empty($clientes)): ?>

            <div class="card-body text-center py-5">

                <i class="fa-solid fa-users fa-3x text-muted mb-3"></i>

                <h5>
                    <?= $busqueda !== ''
                        ? 'No se encontraron resultados'
                        : 'No hay clientes registrados' ?>
                </h5>

                <p class="text-muted mb-3">
                    <?= $busqueda !== ''
                        ? 'Intenta buscar con otro nombre o teléfono.'
                        : 'Comienza registrando tu primer cliente.' ?>
                </p>

                <?php if ($busqueda !== ''): ?>

                    <a href="index.php?modulo=clientes"
                       class="btn btn-outline-secondary">
                        Limpiar búsqueda
                    </a>

                <?php else: ?>

                    <a href="index.php?modulo=clientes&accion=crear"
                       class="btn btn-primary">
                        <i class="fa-solid fa-plus me-1"></i>
                        Registrar cliente
                    </a>

                <?php endif; ?>

            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th class="text-center">Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($clientes as $cliente): ?>

                            <tr>

                                

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($cliente['nombre']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($cliente['telefono'] ?? 'Sin teléfono') ?>
                                </td>

                                <td class="text-center">

                                    <div class="d-flex justify-content-center gap-2">

                                        <a
                                            href="index.php?modulo=clientes&accion=editar&id=<?= (int) $cliente['id'] ?>"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Editar cliente"
                                        >
                                            <i class="fa-solid fa-pen"></i>
                                       </a>

					<button
					    type="button"
					    class="btn btn-sm btn-outline-danger btn-eliminar-cliente"
					    data-id="<?= (int) $cliente['id'] ?>"
					    data-nombre="<?= htmlspecialchars($cliente['nombre'], ENT_QUOTES, 'UTF-8') ?>"
					    data-telefono="<?= htmlspecialchars($cliente['telefono'] ?? 'Sin teléfono', ENT_QUOTES, 'UTF-8') ?>"
					    title="Eliminar cliente"
					>
					    <i class="fa-solid fa-trash"></i>
					</button>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <!-- Información y paginación -->
            <div class="card-footer bg-white">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                    <?php
                    $desde = (($paginaActual - 1) * 25) + 1;
                    $hasta = min($paginaActual * 25, $totalClientes);
                    ?>

                    <small class="text-muted">
                        Mostrando <?= $desde ?>–<?= $hasta ?>
                        de <?= $totalClientes ?> clientes
                    </small>

                    <?php if ($totalPaginas > 1): ?>

                        <nav aria-label="Paginación de clientes">

                            <ul class="pagination pagination-sm mb-0">

                                <li class="page-item <?= $paginaActual <= 1 ? 'disabled' : '' ?>">

                                    <a class="page-link"
                                       href="index.php?modulo=clientes&pagina=<?= $paginaActual - 1 ?>&buscar=<?= urlencode($busqueda) ?>">
                                        Anterior
                                    </a>

                                </li>

                                <?php
                                $inicio = max(1, $paginaActual - 2);
                                $fin = min($totalPaginas, $paginaActual + 2);
                                ?>

                                <?php if ($inicio > 1): ?>

                                    <li class="page-item">
                                        <a class="page-link"
                                           href="index.php?modulo=clientes&pagina=1&buscar=<?= urlencode($busqueda) ?>">
                                            1
                                        </a>
                                    </li>

                                    <?php if ($inicio > 2): ?>
                                        <li class="page-item disabled">
                                            <span class="page-link">...</span>
                                        </li>
                                    <?php endif; ?>

                                <?php endif; ?>

                                <?php for ($i = $inicio; $i <= $fin; $i++): ?>

                                    <li class="page-item <?= $i === $paginaActual ? 'active' : '' ?>">

                                        <a class="page-link"
                                           href="index.php?modulo=clientes&pagina=<?= $i ?>&buscar=<?= urlencode($busqueda) ?>">
                                            <?= $i ?>
                                        </a>

                                    </li>

                                <?php endfor; ?>

                                <?php if ($fin < $totalPaginas): ?>

                                    <?php if ($fin < $totalPaginas - 1): ?>
                                        <li class="page-item disabled">
                                            <span class="page-link">...</span>
                                        </li>
                                    <?php endif; ?>

                                    <li class="page-item">
                                        <a class="page-link"
                                           href="index.php?modulo=clientes&pagina=<?= $totalPaginas ?>&buscar=<?= urlencode($busqueda) ?>">
                                            <?= $totalPaginas ?>
                                        </a>
                                    </li>

                                <?php endif; ?>

                                <li class="page-item <?= $paginaActual >= $totalPaginas ? 'disabled' : '' ?>">

                                    <a class="page-link"
                                       href="index.php?modulo=clientes&pagina=<?= $paginaActual + 1 ?>&buscar=<?= urlencode($busqueda) ?>">
                                        Siguiente
                                    </a>

                                </li>

                            </ul>

                        </nav>

                    <?php endif; ?>

                </div>

            </div>

        <?php endif; ?>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.btn-eliminar-cliente').forEach(boton => {

        boton.addEventListener('click', function () {

            const id = this.dataset.id;
            const nombre = this.dataset.nombre;
            const telefono = this.dataset.telefono;

            Swal.fire({
                icon: 'warning',
                title: '¿Eliminar cliente?',
                html: `
                    <strong>${nombre}</strong>
                    <br>
                    <small class="text-muted">Teléfono: ${telefono}</small>
                `,
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#C74740',
                cancelButtonColor: '#817A72',
                reverseButtons: true,
                focusCancel: true
            }).then(resultado => {

                if (resultado.isConfirmed) {

                    const form = document.createElement('form');

                    form.method = 'POST';
                    form.action = 'index.php?modulo=clientes&accion=eliminar&id=' + encodeURIComponent(id);

                    document.body.appendChild(form);
                    form.submit();

                }

            });

        });

    });

});
</script>
