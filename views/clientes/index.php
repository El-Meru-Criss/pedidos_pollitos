<h1>Clientes</h1>

<?php if (isset($_GET['importados'])): ?>
    <p>
        Se importaron
        <?= (int) $_GET['importados'] ?>
        contactos correctamente.
    </p>
<?php endif; ?>

<p>
    <a href="index.php?modulo=clientes&accion=crear">
        Registrar nuevo cliente
    </a>
</p>
<p>
    <a href="index.php?modulo=clientes&accion=importar">
        Importar contactos
    </a>
</p>

<p>Listado de clientes registrados.</p>

<?php if (empty($clientes)): ?>

    <p>No hay clientes registrados.</p>

<?php else: ?>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Teléfono</th>
		<th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($clientes as $cliente): ?>

                <tr>
                    	<td><?= htmlspecialchars((string) $cliente['id']) ?></td>

            		<td><?= htmlspecialchars($cliente['nombre']) ?></td>

                    	<td>
                        	<?= htmlspecialchars($cliente['telefono'] ?? 'Sin teléfono') ?>
            		</td>
			<td>
			    <a href="index.php?modulo=clientes&accion=editar&id=<?= (int) $cliente['id'] ?>">
			        Editar
			    </a>
				<a href="index.php?modulo=clientes&accion=confirmar_eliminar&id=<?= (int) $cliente['id'] ?>">
				    Eliminar
				</a>
			</td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>
