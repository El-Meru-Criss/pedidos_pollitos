
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <style>
        @page {
            size: letter portrait;
            margin: 0.25in;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8px;
            color: #111;
            margin: 0;
        }

        table.hoja {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        table.hoja td {
            width: 33.333%;
            vertical-align: top;
            padding: 4px;
        }

        .nota {
            border: 1px dashed #777;
            padding: 7px;
            height: 3.35in;
            page-break-inside: avoid;
        }

        .cliente {
            font-size: 11px;
            font-weight: bold;
            text-align: center;
            border-bottom: 1px solid #222;
            padding-bottom: 6px;
            margin-bottom: 7px;
        }

        table.detalle {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        table.detalle th {
            font-size: 7px;
            text-align: left;
            border-bottom: 1px solid #555;
            padding: 3px 1px;
        }

        table.detalle td {
            padding: 5px 1px;
            border-bottom: 1px dotted #999;
            vertical-align: top;
            overflow-wrap: break-word;
        }

        .descripcion {
            width: 57%;
        }

        .cantidad {
            width: 13%;
            text-align: center;
        }

        .precio {
            width: 30%;
        }

        .resumen {
            width: 100%;
            margin-top: 8px;
            border-collapse: collapse;
        }

        .resumen td {
            padding: 5px 2px;
            border-bottom: 1px solid #555;
        }

        .resumen .etiqueta {
            font-weight: bold;
            width: 55%;
        }

        .entrega {
            margin-top: 12px;
            padding-top: 7px;
            border-top: 1px solid #555;
            text-align: center;
            font-weight: bold;
            font-size: 10px;
        }

    </style>
</head>

<body>

<?php
$grupos = array_chunk($pedidos, 9);
?>

<?php foreach ($grupos as $grupoIndice => $grupo): ?>

    <table class="hoja">

        <?php foreach (array_chunk($grupo, 3) as $fila): ?>

            <tr>

                <?php foreach ($fila as $pedido): ?>

                    <td>

                        <div class="nota">

                            <div class="cliente">
                                <?= htmlspecialchars($pedido['cliente']) ?>
                                -
                                <?= htmlspecialchars($pedido['telefono'] ?? 'Sin teléfono') ?>
                            </div>

                            <table class="detalle">

                                <thead>
                                    <tr>
                                        <th class="descripcion">DESCRIPCIÓN</th>
                                        <th class="cantidad">CANT.</th>
                                        <th class="precio">PRECIO</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <tr>
                                        <td class="descripcion">
                                            POLLITOS
                                        </td>

                                        <td class="cantidad">
                                            <?= (int) $pedido['cantidad_pollitos'] ?>
                                        </td>

                                        <td class="precio"></td>
                                    </tr>

                                    <?php foreach ($pedido['productos'] as $producto): ?>

                                        <tr>
                                            <td class="descripcion">
                                                <?= htmlspecialchars($producto) ?>
                                            </td>

                                            <td class="cantidad"></td>

                                            <td class="precio"></td>
                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                            <table class="resumen">

                                <tr>
                                    <td class="etiqueta">
                                        ABONOS:
                                    </td>

                                    <td>
                                        $<?= number_format(
                                            (float) $pedido['total_abonado'],
                                            0,
                                            ',',
                                            '.'
                                        ) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="etiqueta">
                                        TOTAL:
                                    </td>

                                    <td></td>
                                </tr>

                                <tr>
                                    <td class="etiqueta">
                                        SALDO:
                                    </td>

                                    <td></td>
                                </tr>

                            </table>

                            <div class="entrega">
                                R [ &nbsp; ] - T [ &nbsp; ]
                            </div>

                        </div>

                    </td>

                <?php endforeach; ?>

                <?php
                // Completar las columnas vacías de la última fila.
                $faltantes = 3 - count($fila);

                for ($i = 0; $i < $faltantes; $i++):
                ?>
                    <td></td>
                <?php endfor; ?>

            </tr>

        <?php endforeach; ?>

    </table>

    <?php if ($grupoIndice < count($grupos) - 1): ?>
        <div style="page-break-after: always;"></div>
    <?php endif; ?>

<?php endforeach; ?>

</body>
</html>
