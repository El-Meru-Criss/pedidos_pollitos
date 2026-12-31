
<?php
$contactos = $resultadoImportacion['contactos'] ?? [];

$totalContactos = count($contactos);
$totalDuplicados = 0;
$totalNuevos = 0;

foreach ($contactos as $contacto) {
    if (!empty($contacto['duplicado'])) {
        $totalDuplicados++;
    } else {
        $totalNuevos++;
    }
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="h4 mb-1">Contactos encontrados</h2>
        <p class="text-muted mb-0">
            Revisa los datos y selecciona los contactos que deseas registrar.
        </p>
    </div>

    <a href="index.php?modulo=clientes&accion=importar"
       class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i>
        Volver
    </a>
</div>

<?php if (empty($contactos)): ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="fa-solid fa-address-book fs-1 text-muted mb-3"></i>
            <h3 class="h5">No hay contactos para mostrar</h3>
            <p class="text-muted mb-3">
                No se encontraron contactos válidos en el archivo seleccionado.
            </p>
            <a href="index.php?modulo=clientes&accion=importar"
               class="btn btn-primary">
                Seleccionar otro archivo
            </a>
        </div>
    </div>

<?php else: ?>

    <div class="row g-3 mb-4">

        <div class="col-4 col-sm-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Total encontrados</div>
                    <div class="fs-3 fw-semibold">
                        <?= $totalContactos ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-4 col-sm-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Contactos nuevos</div>
                    <div class="fs-3 fw-semibold text-success">
                        <?= $totalNuevos ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-4 col-sm-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Ya registrados</div>
                    <div class="fs-3 fw-semibold text-secondary">
                        <?= $totalDuplicados ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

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

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h3 class="h6 mb-0">Lista de contactos</h3>
            </div>

            <div class="card-body border-bottom">

                <div class="row g-3 align-items-end">

                    <div class="col-12 col-md">
                        <label for="buscarContacto" class="form-label">
                            Buscar contacto
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>

                            <input
                                type="search"
                                class="form-control"
                                id="buscarContacto"
                                placeholder="Nombre o número de teléfono..."
                                autocomplete="off"
                            >
                        </div>
                    </div>

                    <div class="col-12 col-md-auto">
                        <button
                            type="button"
                            class="btn btn-outline-secondary w-100"
                            id="desmarcarTodos"
                        >
                            <i class="fa-solid fa-square-minus me-1"></i>
                            Desmarcar todos
                        </button>
                    </div>

                </div>

		<div class="d-flex flex-wrap gap-3 mt-3 small text-muted">
		    <span>
		        <i class="fa-solid fa-square text-success me-1"></i>
		        Disponible para importar
		    </span>

		    <span>
		        <i class="fa-solid fa-square text-secondary me-1"></i>
		        Ya registrado
		    </span>
		</div>

            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 90px;">
                                Importar
                            </th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            
                        </tr>
                    </thead>

                    <tbody id="listaContactos">

                        <?php foreach ($contactos as $i => $contacto): ?>

                            <?php $duplicado = !empty($contacto['duplicado']); ?>

				<tr
				    class="fila-contacto <?= $duplicado ? 'table-secondary' : 'table-success' ?>"
				    data-nombre="<?= htmlspecialchars($contacto['nombre'], ENT_QUOTES, 'UTF-8') ?>"
				    data-telefono="<?= htmlspecialchars($contacto['telefono'], ENT_QUOTES, 'UTF-8') ?>"
				>
				    <td class="text-center">
				        <input
				            type="checkbox"
				            class="form-check-input checkbox-contacto"
				            name="seleccionados[]"
				            value="<?= (int) $i ?>"
				            <?= $duplicado ? 'disabled' : 'checked' ?>
				            aria-label="Importar <?= htmlspecialchars($contacto['nombre']) ?>"
				        >
				    </td>

				    <td class="fw-medium">
				        <?= htmlspecialchars($contacto['nombre']) ?>
				    </td>

				    <td>
				        <?= htmlspecialchars($contacto['telefono']) ?>
				    </td>
				</tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>
            </div>

            <div
                class="card-body text-center text-muted py-4 d-none"
                id="sinResultados"
            >
                <i class="fa-solid fa-magnifying-glass fs-3 mb-2"></i>
                <p class="mb-0">No se encontraron contactos con esa búsqueda.</p>
            </div>

            <div class="card-body border-top">

                <p class="text-muted small mb-3">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Los contactos nuevos aparecen seleccionados por defecto.
                    Los duplicados no se pueden importar.
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <button
                        type="submit"
                        class="btn btn-primary"
                        <?= $totalNuevos === 0 ? 'disabled' : '' ?>
                    >
                        <i class="fa-solid fa-user-plus me-1"></i>
                        Importar seleccionados
                    </button>

                    <a
                        href="index.php?modulo=clientes&accion=importar"
                        class="btn btn-outline-secondary"
                    >
                        Cancelar
                    </a>
                </div>

            </div>

        </div>

    </form>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const buscador = document.getElementById('buscarContacto');
        const filas = document.querySelectorAll('.fila-contacto');
        const botonDesmarcar = document.getElementById('desmarcarTodos');
        const sinResultados = document.getElementById('sinResultados');

        // Buscar por nombre o teléfono
        buscador.addEventListener('input', function () {

            const termino = this.value.trim().toLocaleLowerCase();
            let visibles = 0;

            filas.forEach(fila => {

                const nombre = fila.dataset.nombre.toLocaleLowerCase();
                const telefono = fila.dataset.telefono.toLocaleLowerCase();

                const coincide =
                    nombre.includes(termino) ||
                    telefono.includes(termino);

                fila.classList.toggle('d-none', !coincide);

                if (coincide) {
                    visibles++;
                }

            });

            sinResultados.classList.toggle('d-none', visibles !== 0);

        });

        // Desmarcar todos los contactos disponibles
        botonDesmarcar.addEventListener('click', function () {

            document.querySelectorAll('.checkbox-contacto:not(:disabled)')
                .forEach(checkbox => {
                    checkbox.checked = false;
                });

        });

    });
    </script>

<?php endif; ?>
