<h1>Cargamentos</h1>

<p>
    <a href="index.php?modulo=cargamentos&accion=crear">
        Registrar cargamento
    </a>
</p>

<?php if (empty($cargamentos)): ?>

    <p>No hay cargamentos registrados.</p>

<?php else: ?>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha de llegada</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($cargamentos as $cargamento): ?>

                <tr>
                    <td><?= (int) $cargamento['id'] ?></td>

                    <td><?= htmlspecialchars($cargamento['fecha_llegada']) ?></td>

                    <td>
                        <a href="index.php?modulo=cargamentos&accion=editar&id=<?= (int) $cargamento['id'] ?>">
                            Editar
                        </a>

                        |

                        <a href="index.php?modulo=cargamentos&accion=confirmar_eliminar&id=<?= (int) $cargamento['id'] ?>">
                            Eliminar
                        </a>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>
