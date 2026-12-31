<?php

require_once __DIR__ . '/app/config/database.php';

$modulo = $_GET['modulo'] ?? 'inicio';
$accion = $_GET['accion'] ?? 'index';

$modulos = [
	'inicio',
	'clientes',
	'cargamentos',
	'pedidos',
	'contenedores',
	'abonos',
	'notitas',
	'historial'
];

if (!in_array($modulo, $modulos, true)) {
    $modulo = 'inicio';
}

$archivo = __DIR__ . '/views/' . $modulo . '/index.php';

if ($modulo === 'inicio') {

    require_once __DIR__ . '/app/controllers/InicioController.php';

    $controlador = new InicioController($pdo);

    $resumen = $controlador->index();

    $archivo = __DIR__ . '/views/inicio.php';
}

// CLIENTES
if ($modulo === 'clientes') {

    require_once __DIR__ . '/app/controllers/ClienteController.php';

    $controlador = new ClienteController($pdo);

    switch ($accion) {

        case 'crear':
            $archivo = __DIR__ . '/views/clientes/crear.php';
            break;

        case 'guardar':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?modulo=clientes');
                exit;
            }

            if ($controlador->guardar()) {
                header('Location: index.php?modulo=clientes');
                exit;
            }

            $error = 'El nombre del cliente es obligatorio.';
            $archivo = __DIR__ . '/views/clientes/crear.php';
            break;

        case 'editar':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id || !$cliente = $controlador->editar($id)) {
                header('Location: index.php?modulo=clientes');
                exit;
            }

            $archivo = __DIR__ . '/views/clientes/editar.php';
            break;

        case 'actualizar':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?modulo=clientes');
                exit;
            }

            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id || !$cliente = $controlador->editar($id)) {
                header('Location: index.php?modulo=clientes');
                exit;
            }

            if ($controlador->actualizar($id)) {
                header('Location: index.php?modulo=clientes');
                exit;
            }

            $cliente['nombre'] = $_POST['nombre'] ?? '';
            $cliente['telefono'] = $_POST['telefono'] ?? '';
            $error = 'El nombre del cliente es obligatorio.';
            $archivo = __DIR__ . '/views/clientes/editar.php';
            break;

        /*case 'confirmar_eliminar':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id || !$cliente = $controlador->editar($id)) {
                header('Location: index.php?modulo=clientes');
                exit;
            }

            $archivo = __DIR__ . '/views/clientes/eliminar.php';
            break;*/

        case 'eliminar':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?modulo=clientes');
                exit;
            }

            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id || !$cliente = $controlador->editar($id)) {
                header('Location: index.php?modulo=clientes');
                exit;
            }

            if ($controlador->eliminar($id)) {
                header('Location: index.php?modulo=clientes');
                exit;
            }

            $error = 'No se pudo eliminar el cliente. Es posible que tenga pedidos asociados.';
            $archivo = __DIR__ . '/views/clientes/eliminar.php';
            break;


        // Mostrar formulario de importación.
        case 'importar':

            $archivo = __DIR__ . '/views/clientes/importar.php';
            break;


        // Leer el archivo VCF y mostrar la vista previa.
        case 'analizar':

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?modulo=clientes');
                exit;
            }

            $resultadoImportacion = $controlador->importarArchivo();

            if (!empty($resultadoImportacion['error'])) {
                $error = $resultadoImportacion['error'];
                $archivo = __DIR__ . '/views/clientes/importar.php';
                break;
            }

            $archivo = __DIR__ . '/views/clientes/previsualizar.php';
            break;


        // Guardar únicamente los contactos seleccionados.
        case 'confirmar_importacion':

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?modulo=clientes');
                exit;
            }

            $contactos = json_decode(
                $_POST['contactos_json'] ?? '',
                true
            );

            $seleccionados = $_POST['seleccionados'] ?? [];

            if (!is_array($contactos) || !is_array($seleccionados)) {
                header('Location: index.php?modulo=clientes');
                exit;
            }

            $paraImportar = [];

            foreach ($seleccionados as $indice) {
                if (
                    filter_var($indice, FILTER_VALIDATE_INT) === false ||
                    !isset($contactos[$indice]) ||
                    !is_array($contactos[$indice])
                ) {
                    continue;
                }

                $paraImportar[] = $contactos[$indice];
            }

            try {
                $importados = $controlador->confirmarImportacion($paraImportar);

                header(
                    'Location: index.php?modulo=clientes&importados='
                    . $importados
                );
                exit;

            } catch (Throwable $e) {
                error_log('Error importando contactos: ' . $e->getMessage());

                $error = 'No se pudieron importar los contactos.';
                $archivo = __DIR__ . '/views/clientes/importar.php';
                break;
            }


		case 'index':
		default:

		    $datos = $controlador->index();

		    $clientes = $datos['clientes'];
		    $totalClientes = $datos['total'];
		    $paginaActual = $datos['pagina'];
		    $totalPaginas = $datos['totalPaginas'];
		    $busqueda = $datos['busqueda'];

		    break;
    }
}


// CARGAMENTOS
if ($modulo === 'cargamentos') {

    require_once __DIR__ . '/app/controllers/CargamentoController.php';

    $controlador = new CargamentoController($pdo);

    switch ($accion) {

        case 'crear':
            $archivo = __DIR__ . '/views/cargamentos/crear.php';
            break;

        case 'guardar':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?modulo=cargamentos');
                exit;
            }

            $fecha = $_POST['fecha_llegada'] ?? '';

            if ($controlador->guardar()) {
                header('Location: index.php?modulo=cargamentos');
                exit;
            }

            $error = 'La fecha introducida no es válida.';
            $archivo = __DIR__ . '/views/cargamentos/crear.php';
            break;

        case 'editar':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id || !$cargamento = $controlador->editar($id)) {
                header('Location: index.php?modulo=cargamentos');
                exit;
            }

            $archivo = __DIR__ . '/views/cargamentos/editar.php';
            break;

        case 'actualizar':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?modulo=cargamentos');
                exit;
            }

            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id || !$cargamento = $controlador->editar($id)) {
                header('Location: index.php?modulo=cargamentos');
                exit;
            }

            if ($controlador->actualizar($id)) {
                header('Location: index.php?modulo=cargamentos');
                exit;
            }

            $error = 'La fecha introducida no es válida.';
            $cargamento['fecha_llegada'] = $_POST['fecha_llegada'] ?? '';
            $archivo = __DIR__ . '/views/cargamentos/editar.php';
            break;

        case 'confirmar_eliminar':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id || !$cargamento = $controlador->editar($id)) {
                header('Location: index.php?modulo=cargamentos');
                exit;
            }

            $archivo = __DIR__ . '/views/cargamentos/eliminar.php';
            break;

        case 'eliminar':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?modulo=cargamentos');
                exit;
            }

            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id || !$cargamento = $controlador->editar($id)) {
                header('Location: index.php?modulo=cargamentos');
                exit;
            }

            if ($controlador->eliminar($id)) {
                header('Location: index.php?modulo=cargamentos');
                exit;
            }

            $error = 'No se pudo eliminar el cargamento. Es posible que tenga pedidos asociados.';
            $archivo = __DIR__ . '/views/cargamentos/eliminar.php';
            break;

        case 'index':
        default:
            $cargamentos = $controlador->index();
            break;
    }
}


// PEDIDOS
if ($modulo === 'pedidos') {

    require_once __DIR__ . '/app/controllers/PedidoController.php';

    $controlador = new PedidoController($pdo);

    $filtroCargamento = filter_var(
        $_GET['cargamento_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$filtroCargamento || $filtroCargamento < 1) {
        $filtroCargamento = null;
    }

    switch ($accion) {

        case 'crear':

            $datos = $controlador->datosFormulario();

            $clientes = $datos['clientes'];
            $cargamentos = $datos['cargamentos'];

            $pedido = [
                'productos' => ['']
            ];

            $archivo = __DIR__ . '/views/pedidos/crear.php';
            break;


        case 'guardar':

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?modulo=pedidos');
                exit;
            }

            $datos = $controlador->datosFormulario();

            $clientes = $datos['clientes'];
            $cargamentos = $datos['cargamentos'];

            $pedido = [
                'cargamento_id' => $_POST['cargamento_id'] ?? '',
                'cliente_id' => $_POST['cliente_id'] ?? '',
                'cantidad_pollitos' => $_POST['cantidad_pollitos'] ?? '',
                'productos' => $_POST['productos'] ?? ['']
            ];

            if ($controlador->guardar()) {
                header('Location: index.php?modulo=pedidos');
                exit;
            }

            $error = 'No se pudo guardar el pedido. Verifica los datos y que el cliente no tenga ya un pedido en ese cargamento.';

            $archivo = __DIR__ . '/views/pedidos/crear.php';
            break;


        case 'editar':

            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id || !$pedido = $controlador->editar($id)) {
                header('Location: index.php?modulo=pedidos');
                exit;
            }

            $datos = $controlador->datosFormulario();

            $clientes = $datos['clientes'];
            $cargamentos = $datos['cargamentos'];

            $archivo = __DIR__ . '/views/pedidos/editar.php';
            break;


        case 'actualizar':

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?modulo=pedidos');
                exit;
            }

            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id || !$pedido = $controlador->editar($id)) {
                header('Location: index.php?modulo=pedidos');
                exit;
            }

            $datos = $controlador->datosFormulario();

            $clientes = $datos['clientes'];
            $cargamentos = $datos['cargamentos'];

            if ($controlador->actualizar($id)) {
                header('Location: index.php?modulo=pedidos');
                exit;
            }

            $pedido['cargamento_id'] = $_POST['cargamento_id'] ?? '';
            $pedido['cliente_id'] = $_POST['cliente_id'] ?? '';
            $pedido['cantidad_pollitos'] = $_POST['cantidad_pollitos'] ?? '';

            $productosIngresados = $_POST['productos'] ?? [];

            if (!is_array($productosIngresados)) {
                $productosIngresados = [];
            }

            $pedido['productos'] = [];

            foreach ($productosIngresados as $producto) {
                if (is_string($producto)) {
                    $pedido['productos'][] = [
                        'descripcion' => $producto
                    ];
                }
            }

            $error = 'No se pudo actualizar el pedido. Verifica los datos y que no exista otro pedido para ese cliente en el cargamento seleccionado.';

            $archivo = __DIR__ . '/views/pedidos/editar.php';
            break;


        case 'confirmar_eliminar':

            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id || !$pedido = $controlador->editar($id)) {
                header('Location: index.php?modulo=pedidos');
                exit;
            }

            $archivo = __DIR__ . '/views/pedidos/eliminar.php';
            break;


        case 'eliminar':

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?modulo=pedidos');
                exit;
            }

            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id || !$pedido = $controlador->editar($id)) {
                header('Location: index.php?modulo=pedidos');
                exit;
            }

            if ($controlador->eliminar($id)) {
                header('Location: index.php?modulo=pedidos');
                exit;
            }

            $error = 'No se pudo eliminar el pedido. Es posible que tenga contenedores asignados y seguimiento pendiente.';

            $archivo = __DIR__ . '/views/pedidos/eliminar.php';
            break;


        case 'index':
        default:

            $datos = $controlador->datosFormulario();

            $cargamentos = $datos['cargamentos'];

            $pedidos = $controlador->index($filtroCargamento);

            break;
    }
}


// ==========================================
// MÓDULO CONTENEDORES
// ==========================================

if ($modulo === 'contenedores') {

    require_once __DIR__ . '/app/controllers/ContenedorController.php';

    $controlador = new ContenedorController($pdo);

    switch ($accion) {

        case 'detalle':

            $id = filter_var(
                $_GET['id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $pedido = ($id !== false && $id !== null && $id > 0)
                ? $controlador->detalle($id)
                : null;

            if (!$pedido) {
                header('Location: index.php?modulo=contenedores');
                exit;
            }

            $tipos = $controlador->tipos();

            $archivo = __DIR__ . '/views/contenedores/detalle.php';

            break;


        case 'guardar':

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?modulo=contenedores');
                exit;
            }

            $id = filter_var(
                $_GET['id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $resultado = $controlador->guardarEntrega();

            if ($id === false || $id === null || $id < 1) {
                header('Location: index.php?modulo=contenedores');
                exit;
            }

            $estado = $resultado ? 'ok' : 'error';

            header(
                'Location: index.php?modulo=contenedores&accion=detalle&id='
                . $id . '&resultado=' . $estado
            );

            exit;


        case 'devolver':

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?modulo=contenedores');
                exit;
            }

            $id = filter_var(
                $_GET['id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $resultado = $controlador->registrarDevolucion();

            if ($id === false || $id === null || $id < 1) {
                header('Location: index.php?modulo=contenedores');
                exit;
            }

            $estado = $resultado ? 'ok' : 'error';

            header(
                'Location: index.php?modulo=contenedores&accion=detalle&id='
                . $id . '&resultado=' . $estado
            );

            exit;


        case 'index':
        default:

            $pedidos = $controlador->index();

            $archivo = __DIR__ . '/views/contenedores/index.php';

            break;
    }
}


// ==========================================
// MÓDULO ABONOS
// ==========================================

if ($modulo === 'abonos') {

    require_once __DIR__ . '/app/controllers/AbonoController.php';

    $controlador = new AbonoController($pdo);

    switch ($accion) {

        case 'detalle':

            $id = filter_var(
                $_GET['id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $pedido = ($id !== false && $id !== null && $id > 0)
                ? $controlador->detalle($id)
                : null;

            if (!$pedido) {
                header('Location: index.php?modulo=abonos');
                exit;
            }

            $archivo = __DIR__ . '/views/abonos/detalle.php';

            break;


        case 'guardar':

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?modulo=abonos');
                exit;
            }

            $id = filter_var(
                $_GET['id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $pedidoId = filter_var(
                $_POST['pedido_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (
                $id === false || $id === null || $id < 1 ||
                $pedidoId !== $id
            ) {
                header('Location: index.php?modulo=abonos');
                exit;
            }

            $resultado = $controlador->guardar();

            $estado = $resultado ? 'ok' : 'error';

            header(
                'Location: index.php?modulo=abonos&accion=detalle&id='
                . $id . '&resultado=' . $estado
            );

            exit;


	// Editar un abono.
	case 'editar_abono':

	    $id = filter_var(
	        $_GET['id'] ?? null,
	        FILTER_VALIDATE_INT
	    );

	    $abono = ($id !== false && $id !== null && $id > 0)
	        ? $controlador->obtenerAbono($id)
	        : null;

	    if (!$abono) {
	        header('Location: index.php?modulo=abonos');
	        exit;
	    }

	    $pedidos = $controlador->pedidosDisponibles();

	    $archivo = __DIR__ . '/views/abonos/editar.php';

	    break;


	// Actualizar un abono.
	case 'actualizar':

	    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	        header('Location: index.php?modulo=abonos');
	        exit;
	    }

	    $id = filter_var(
	        $_GET['id'] ?? null,
	        FILTER_VALIDATE_INT
	    );

	    $abono = ($id !== false && $id !== null && $id > 0)
	        ? $controlador->obtenerAbono($id)
	        : null;

	    if (!$abono || (int) ($_POST['abono_id'] ?? 0) !== (int) $id) {
	        header('Location: index.php?modulo=abonos');
	        exit;
	    }

	    $resultado = $controlador->actualizar();

	    if ($resultado) {
		$pedidoId = (int) $abono['pedido_id'];
	        //$pedidoId = (int) $_POST['pedido_id'];

	        header(
	            'Location: index.php?modulo=abonos&accion=detalle&id='
	            . $pedidoId . '&resultado=ok'
	        );
	        exit;
	    }

	    $abono = $controlador->obtenerAbono($id);
	    $pedidos = $controlador->pedidosDisponibles();

	    $error = 'No se pudo actualizar el abono. Verifica los datos.';

	    $archivo = __DIR__ . '/views/abonos/editar.php';

	    break;


	// Eliminar un abono.
	case 'eliminar':

	    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	        header('Location: index.php?modulo=abonos');
	        exit;
	    }

	    $id = filter_var(
	        $_GET['id'] ?? null,
	        FILTER_VALIDATE_INT
	    );

	    $abono = ($id !== false && $id !== null && $id > 0)
	        ? $controlador->obtenerAbono($id)
	        : null;

	    if (!$abono) {
	        header('Location: index.php?modulo=abonos');
	        exit;
	    }

	    $pedidoId = (int) $abono['pedido_id'];

	    $resultado = $controlador->eliminar($id);

	    $estado = $resultado ? 'ok' : 'error';

	    header(
	        'Location: index.php?modulo=abonos&accion=detalle&id='
	        . $pedidoId . '&resultado=' . $estado
	    );

	    exit;



        case 'index':
        default:

            $pedidos = $controlador->index();

            $archivo = __DIR__ . '/views/abonos/index.php';

            break;
    }
}


// ==========================================
// MÓDULO NOTITAS
// ==========================================

if ($modulo === 'notitas') {

    require_once __DIR__ . '/app/controllers/NotitaController.php';

    $controlador = new NotitaController($pdo);

    switch ($accion) {

        case 'generar':

            $cargamentoId = filter_var(
                $_GET['cargamento_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (
                $cargamentoId === false ||
                $cargamentoId === null ||
                $cargamentoId < 1
            ) {
                header('Location: index.php?modulo=notitas');
                exit;
            }

            $pedidos = $controlador->pedidos($cargamentoId);

            if (empty($pedidos)) {
                header('Location: index.php?modulo=notitas');
                exit;
            }

            // Cargar la plantilla HTML del PDF.
            ob_start();

            require __DIR__ . '/views/notitas/pdf.php';

            $html = ob_get_clean();

            // Cargar Dompdf.
            require_once __DIR__ . '/vendor/autoload.php';

            $dompdf = new \Dompdf\Dompdf();

            $dompdf->setPaper('letter', 'portrait');

            $dompdf->loadHtml($html, 'UTF-8');

            $dompdf->render();

            $dompdf->stream(
                'notitas-cargamento-' . $cargamentoId . '.pdf',
                ['Attachment' => false]
            );

            exit;


        case 'index':
        default:

            $cargamentos = $controlador->index();

            $archivo = __DIR__ . '/views/notitas/index.php';

            break;
    }
}

// ==========================================
// MÓDULO HISTORIAL
// ==========================================

if ($modulo === 'historial') {

    require_once __DIR__ . '/app/controllers/HistorialController.php';

    $controlador = new HistorialController($pdo);

    switch ($accion) {

        case 'detalle':

            $id = filter_input(
                INPUT_GET,
                'id',
                FILTER_VALIDATE_INT
            );

            if (!$id || $id < 1) {
                header('Location: index.php?modulo=historial');
                exit;
            }

            $pedido = $controlador->detalle($id);

            if (!$pedido) {
                header('Location: index.php?modulo=historial');
                exit;
            }

            $archivo = __DIR__ . '/views/historial/detalle.php';

            break;

        case 'index':
        default:

            $datos = $controlador->index();

            $archivo = __DIR__ . '/views/historial/index.php';

            break;
    }
}

// Cargar vista
/*if (file_exists($archivo)) {
    require $archivo;
} else {
    echo 'El módulo todavía no está implementado.';
}*/

// Cargar vista dentro del layout general.
if (file_exists($archivo)) {

    require __DIR__ . '/views/layouts/header.php';

    require $archivo;

    require __DIR__ . '/views/layouts/footer.php';

} else {

    echo 'El módulo todavía no está implementado.';

}
