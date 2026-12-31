<?php if (!empty($error)): ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'error',
                title: 'No se pudo eliminar',
                text: <?= json_encode($error, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#D97732'
            }).then(() => {
                window.location.href = 'index.php?modulo=clientes';
            });
        });
    </script>

<?php else: ?>

    <form
        id="formEliminarCliente"
        method="POST"
        action="index.php?modulo=clientes&accion=eliminar&id=<?= (int) $cliente['id'] ?>"
    ></form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            Swal.fire({
                icon: 'warning',
                title: '¿Eliminar cliente?',
                html: `
                    <p class="mb-2">
                        ¿Estás seguro de que deseas eliminar a este cliente?
                    </p>
                    <strong><?= htmlspecialchars($cliente['nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <br>
                    <small class="text-muted">
                        Teléfono: <?= htmlspecialchars($cliente['telefono'] ?? 'Sin teléfono', ENT_QUOTES, 'UTF-8') ?>
                    </small>
                `,
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#C74740',
                cancelButtonColor: '#817A72',
                reverseButtons: true,
                focusCancel: true
            }).then((resultado) => {

                if (resultado.isConfirmed) {
                    document.getElementById('formEliminarCliente').submit();
                } else {
                    window.location.href = 'index.php?modulo=clientes';
                }

            });

        });
    </script>

<?php endif; ?>
