<?php

require_once __DIR__ . '/../models/Cliente.php';

class ClienteController
{
    private Cliente $modelo;

    public function __construct(PDO $pdo)
    {
        $this->modelo = new Cliente($pdo);
    }

	// Mostrar clientes paginados y permitir búsqueda.
	public function index(): array
	{
	    $limite = 25;

	    $busqueda = trim($_GET['buscar'] ?? '');

	    $total = $this->modelo->contarBusqueda($busqueda);

	    $totalPaginas = max(1, (int) ceil($total / $limite));

	    $pagina = max(1, (int) ($_GET['pagina'] ?? 1));

	    $pagina = min($pagina, $totalPaginas);

	    $offset = ($pagina - 1) * $limite;

	    return [
	        'clientes' => $this->modelo->obtenerPaginados(
	            $busqueda,
	            $limite,
	            $offset
	        ),
	        'total' => $total,
	        'pagina' => $pagina,
	        'totalPaginas' => $totalPaginas,
	        'busqueda' => $busqueda
	    ];
	}

    // Mostrar formulario de creación
    public function crear(): void
    {
        // La vista se encargará del formulario
    }

    // Guardar un cliente
    public function guardar(): bool
    {
        $nombre = trim($_POST['nombre'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if ($nombre === '') {
            return false;
        }

        return $this->modelo->crear(
            $nombre,
            $telefono !== '' ? $telefono : null
        );
    }

    // Obtener datos para editar
    public function editar(int $id): ?array
    {
        return $this->modelo->obtenerPorId($id);
    }

    // Actualizar un cliente
    public function actualizar(int $id): bool
    {
        $nombre = trim($_POST['nombre'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if ($nombre === '') {
            return false;
        }

        return $this->modelo->actualizar(
            $id,
            $nombre,
            $telefono !== '' ? $telefono : null
        );
    }

    // Eliminar un cliente
	public function eliminar(int $id): bool
	{
	    try {
	        return $this->modelo->eliminar($id);
	    } catch (PDOException $e) {
	        error_log('Error al eliminar cliente: ' . $e->getMessage());

	        return false;
	    }
	}


    // Importar contactos desde un archivo VCF.
    public function importarArchivo(): array
    {
        require_once __DIR__ . '/../helpers/VCardImporter.php';

        if (!isset($_FILES['archivo_vcf'])) {
            return [
                'error' => 'No se seleccionó ningún archivo.'
            ];
        }

        $archivo = $_FILES['archivo_vcf'];

        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            return [
                'error' => 'Ocurrió un error al subir el archivo.'
            ];
        }

        // Límite de 2 MB.
        if ($archivo['size'] > 2 * 1024 * 1024) {
            return [
                'error' => 'El archivo no puede superar los 2 MB.'
            ];
        }

        $extension = strtolower(
            pathinfo($archivo['name'], PATHINFO_EXTENSION)
        );

        if ($extension !== 'vcf') {
            return [
                'error' => 'El archivo debe tener extensión .vcf.'
            ];
        }

        if (!is_uploaded_file($archivo['tmp_name'])) {
            return [
                'error' => 'El archivo recibido no es válido.'
            ];
        }

        $contenido = file_get_contents($archivo['tmp_name']);

        if ($contenido === false || $contenido === '') {
            return [
                'error' => 'El archivo está vacío o no se pudo leer.'
            ];
        }

        $contactos = VCardImporter::leer($contenido);

        if (empty($contactos)) {
            return [
                'error' => 'No se encontraron contactos con nombre y teléfono.'
            ];
        }

        if (count($contactos) > 500) {
            return [
                'error' => 'El archivo contiene demasiados contactos. Máximo: 500.'
            ];
        }

        $telefonosExistentes = $this->modelo->obtenerTelefonosExistentes();

        $normalizar = function (string $telefono): string {
            return preg_replace('/\D+/', '', $telefono);
        };

        $mapaExistentes = [];

        foreach ($telefonosExistentes as $telefono) {
            $numero = $normalizar((string) $telefono);

            if ($numero !== '') {
                $mapaExistentes[$numero] = true;
            }
        }

        $vistos = [];
        $vistaPrevia = [];

        foreach ($contactos as $contacto) {
            $telefono = $normalizar($contacto['telefono']);

            if ($telefono === '') {
                continue;
            }

            $duplicado = isset($mapaExistentes[$telefono])
                || isset($vistos[$telefono]);

            $vistos[$telefono] = true;

            $vistaPrevia[] = [
                'nombre' => mb_substr($contacto['nombre'], 0, 150),
                'telefono' => mb_substr($contacto['telefono'], 0, 30),
                'duplicado' => $duplicado
            ];
        }

        return [
            'contactos' => $vistaPrevia,
            'error' => empty($vistaPrevia)
                ? 'No se encontraron contactos válidos.'
                : null
        ];
    }

    // Confirmar importación de los contactos seleccionados.
    public function confirmarImportacion(array $contactos): int
    {
        $seleccionados = [];

        foreach ($contactos as $contacto) {
            if (!is_array($contacto)) {
                continue;
            }

            $nombre = trim((string) ($contacto['nombre'] ?? ''));
            $telefono = trim((string) ($contacto['telefono'] ?? ''));

            if ($nombre === '' || $telefono === '') {
                continue;
            }

            $seleccionados[] = [
                'nombre' => mb_substr($nombre, 0, 150),
                'telefono' => mb_substr($telefono, 0, 30)
            ];
        }

        return $this->modelo->importarVarios($seleccionados);
    }


}
