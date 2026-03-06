<?php
/**
 * Error Page
 * Variables opcionales:
 * - $code (int)
 * - $message (string)
 * - $debug (string)
 */

$code = $code ?? http_response_code() ?? 500;
$message = $message ?? 'Ha ocurrido un error inesperado.';
?>

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="card shadow-lg border-0 text-center p-4" style="max-width:500px; width:100%;">

        <!-- Código -->
        <h1 class="display-1 text-danger fw-bold mb-3">
            <?= htmlspecialchars($code) ?>
        </h1>

        <!-- Icono -->
        <div class="fs-1 mb-3">
            🚫
        </div>

        <!-- Mensaje -->
        <p class="lead text-muted mb-4">
            <?= htmlspecialchars($message) ?>
        </p>

        <!-- Botones -->
        <div class="d-flex justify-content-center gap-3">

            <a href="/" class="btn btn-primary">
                <i class="fa-solid fa-house me-2"></i>
                Volver al inicio
            </a>

            <button onclick="history.back()" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-2"></i>
                Regresar
            </button>

        </div>

        <?php if (!empty($debug)): ?>

            <hr class="my-4">

            <!-- Debug -->
            <div class="text-start">

                <strong class="text-danger">
                    Detalle técnico:
                </strong>

                <pre class="bg-light border rounded p-3 small mt-2">
<?= htmlspecialchars($debug) ?>
                </pre>

            </div>

        <?php endif; ?>

    </div>

</div>