<?php

class VCardImporter
{
    public static function leer(string $contenido): array
    {
        $contenido = str_replace(
            ["\r\n", "\r"],
            "\n",
            $contenido
        );

        // Unir líneas partidas de vCard.
        $lineas = explode("\n", $contenido);
        $unidas = [];

        foreach ($lineas as $linea) {
            if (
                !empty($unidas) &&
                isset($linea[0]) &&
                ($linea[0] === ' ' || $linea[0] === "\t")
            ) {
                $ultimo = count($unidas) - 1;
                $unidas[$ultimo] .= substr($linea, 1);
            } else {
                $unidas[] = $linea;
            }
        }

        $contactos = [];
        $contacto = null;

        foreach ($unidas as $linea) {
            $linea = trim($linea);

            if (strcasecmp($linea, 'BEGIN:VCARD') === 0) {
                $contacto = [
                    'nombre' => '',
                    'nombre_n' => '',
                    'telefono' => ''
                ];

                continue;
            }

            if (strcasecmp($linea, 'END:VCARD') === 0) {

                if ($contacto !== null) {
                    $nombre = $contacto['nombre'] !== ''
                        ? $contacto['nombre']
                        : $contacto['nombre_n'];

                    $telefono = trim($contacto['telefono']);

			// Eliminar código de país (+57, +593, etc.).
			$telefono = preg_replace('/^\+57\s*/', '', $telefono);

                    // Excluir contactos sin nombre o teléfono.
                    // También excluye números cortos de servicios.
                    $digitos = preg_replace('/\D+/', '', $telefono);

                    if (
                        trim($nombre) !== '' &&
                        strlen($digitos) >= 7
                    ) {
                        $contactos[] = [
                            'nombre' => trim($nombre),
                            'telefono' => $telefono
                        ];
                    }
                }

                $contacto = null;
                continue;
            }

            if ($contacto === null || !str_contains($linea, ':')) {
                continue;
            }

            [$propiedad, $valor] = explode(':', $linea, 2);

            // IMPORTANTE:
            // El nombre de la propiedad siempre es lo que aparece
            // antes del primer punto y coma.
            $partes = explode(';', $propiedad);
            $nombrePropiedad = strtoupper(trim($partes[0]));

            // Decodificar texto quoted-printable.
            if (
                stripos(
                    $propiedad,
                    'ENCODING=QUOTED-PRINTABLE'
                ) !== false
            ) {
                $valor = quoted_printable_decode($valor);
            }

            $valor = self::decodificar($valor);

            if ($nombrePropiedad === 'FN' && $contacto['nombre'] === '') {
                $contacto['nombre'] = $valor;
            }

            if ($nombrePropiedad === 'N' && $contacto['nombre_n'] === '') {

                $componentes = explode(';', $valor);

                $orden = [
                    $componentes[3] ?? '',
                    $componentes[1] ?? '',
                    $componentes[2] ?? '',
                    $componentes[0] ?? '',
                    $componentes[4] ?? ''
                ];

                $contacto['nombre_n'] = implode(
                    ' ',
                    array_filter(array_map('trim', $orden))
                );
            }

            if ($nombrePropiedad === 'TEL' && $contacto['telefono'] === '') {
                $contacto['telefono'] = $valor;
            }
        }

        return $contactos;
    }

    private static function decodificar(string $valor): string
    {
        $valor = str_replace(
            ['\\n', '\\N', '\\,', '\\;', '\\\\'],
            [" ", " ", ",", ";", "\\"],
            $valor
        );

        return trim($valor);
    }
}
