
<?php
$totalPollitos = 0;
$pedidosPorFecha = [];

foreach ($pedidos as $pedido) {
    $fecha = $pedido['fecha_llegada'];

    $totalPollitos += (int) $pedido['cantidad_pollitos'];

    if (!isset($pedidosPorFecha[$fecha])) {
        $pedidosPorFecha[$fecha] = [];
    }

    $pedidosPorFecha[$fecha][] = $pedido;
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="h4 mb-1">Pedidos</h2>
        <p class="text-muted mb-0">
            Consulta y administra los pedidos por fecha de cargamento.
        </p>
    </div>

    <a href="index.php?modulo=pedidos&accion=crear"
       class="btn btn-primary">
        <i class="fa-solid fa-plus me-1"></i>
        Registrar pedido
    </a>
</div>

<!-- Filtro de cargamentos -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="index.php">
            <input type="hidden" name="modulo" value="pedidos">

            <div class="row g-3 align-items-end">

                <div class="col-12 col-md-6">
                    <label for="cargamento_id" class="form-label">
                        Filtrar por cargamento
                    </label>

                    <select
                        class="form-select"
                        name="cargamento_id"
                        id="cargamento_id"
                    >
                        <option value="">Todos los cargamentos</option>

                        <?php foreach ($cargamentos as $cargamento): ?>
                            <option
                                value="<?= (int) $cargamento['id'] ?>"
                                <?= ($filtroCargamento == $cargamento['id']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($cargamento['fecha_llegada']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-auto">
                    <button type="submit" class="btn btn-outline-primary pp-outline-primary">
                        <i class="fa-solid fa-filter me-1"></i>
                        Filtrar
                    </button>

                    <a href="index.php?modulo=pedidos"
                       class="btn btn-outline-secondary">
                        <i class="fa-solid fa-xmark me-1"></i>
                        Limpiar
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

<?php if (empty($pedidos)): ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="fa-solid fa-clipboard-list fs-1 text-muted mb-3"></i>

            <h3 class="h5">No hay pedidos registrados</h3>

            <p class="text-muted mb-3">
                Todavía no hay pedidos para mostrar en esta selección.
            </p>

            <a href="index.php?modulo=pedidos&accion=crear"
               class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i>
                Registrar primer pedido
            </a>
        </div>
    </div>

<?php else: ?>

    


	<!-- Pedidos agrupados por fecha -->
	<div class="accordion" id="accordionCargamentos">

	    <?php $indice = 0; ?>

	    <?php foreach ($pedidosPorFecha as $fecha => $pedidosFecha): ?>

	        <?php
	        $totalFecha = 0;

	        foreach ($pedidosFecha as $pedido) {
	            $totalFecha += (int) $pedido['cantidad_pollitos'];
	        }

	        $fechaFormateada = date('d/m/Y', strtotime($fecha));

	        $headingId = 'headingCargamento' . $indice;
	        $collapseId = 'collapseCargamento' . $indice;

	        $abierto = ($indice === 0);
	        ?>

	        <div class="accordion-item border-0 shadow-sm rounded-3 mb-3 overflow-hidden">

	            <h3 class="accordion-header" id="<?= $headingId ?>">

	                <button
	                    class="accordion-button <?= $abierto ? '' : 'collapsed' ?>"
	                    type="button"
	                    data-bs-toggle="collapse"
	                    data-bs-target="#<?= $collapseId ?>"
	                    aria-expanded="<?= $abierto ? 'true' : 'false' ?>"
	                    aria-controls="<?= $collapseId ?>"
	                >

	                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 w-100 me-3">

	                        <div>
	                            <div class="fw-semibold">
	                                <i class="fa-solid fa-calendar-day text-primary me-2"></i>
	                                <?= htmlspecialchars($fechaFormateada) ?>
	                            </div>

	                            <div class="small text-muted mt-1">
	                                <?= count($pedidosFecha) ?>
	                                <?= count($pedidosFecha) === 1 ? 'pedido' : 'pedidos' ?>
	                            </div>
	                        </div>

	                        <span class="badge text-bg-light fs-6">
	                            <?= number_format($totalFecha, 0, ',', '.') ?>
	                            pollitos
	                        </span>

	                    </div>

	                </button>

	            </h3>

	            <div
	                id="<?= $collapseId ?>"
	                class="accordion-collapse collapse <?= $abierto ? 'show' : '' ?>"
	                aria-labelledby="<?= $headingId ?>"
	                data-bs-parent="#accordionCargamentos"
	            >

	                <div class="accordion-body p-0">

	                    <div class="table-responsive">
	                        <table class="table table-hover align-middle mb-0">

	                            <thead class="table-light">
	                                <tr>
	                                    <th class="ps-4">Cliente</th>
	                                    <th>Pollitos</th>
	                                    <th class="text-center" style="width: 120px;">
	                                        Acciones
	                                    </th>
	                                </tr>
	                            </thead>

	                            <tbody>

	                                <?php foreach ($pedidosFecha as $pedido): ?>

	                                    <tr>

	                                        <td class="ps-4 fw-medium">
	                                            <?= htmlspecialchars($pedido['cliente']) ?>
	                                        </td>

	                                        <td>
	                                            <span class="fw-semibold">
	                                                <?= number_format((int) $pedido['cantidad_pollitos'], 0, ',', '.') ?>
	                                            </span>
	                                        </td>

	                                        <td>
	                                            <div class="d-flex justify-content-center gap-1">

	                                                <a
	                                                    href="index.php?modulo=pedidos&accion=editar&id=<?= (int) $pedido['id'] ?>"
	                                                    class="btn btn-sm btn-outline-primary"
	                                                    title="Editar pedido"
	                                                    aria-label="Editar pedido"
	                                                >
	                                                    <i class="fa-solid fa-pen"></i>
	                                                </a>

	                                                <a
	                                                    href="index.php?modulo=pedidos&accion=confirmar_eliminar&id=<?= (int) $pedido['id'] ?>"
	                                                    class="btn btn-sm btn-outline-danger"
	                                                    title="Eliminar pedido"
	                                                    aria-label="Eliminar pedido"
	                                                >
	                                                    <i class="fa-solid fa-trash"></i>
	                                                </a>

	                                            </div>
	                                        </td>

	                                    </tr>

	                                <?php endforeach; ?>

	                            </tbody>

	                        </table>
	                    </div>

	                </div>

	            </div>

	        </div>

	        <?php $indice++; ?>

	    <?php endforeach; ?>

	</div>


<?php endif; ?>
