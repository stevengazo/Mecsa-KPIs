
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

<div >

    <!-- Código -->
    <h1 >
        <?= htmlspecialchars($code) ?>
    </h1>

    <!-- Mensaje principal -->
    <p >
        <?= htmlspecialchars($message) ?>
    </p>

    <!-- Ilustración simple -->
    <div >
        🚫
    </div>

    <!-- Botones -->
    <div >

        <a href="/"
           >
            Volver al inicio
        </a>

        <button onclick="history.back()">
            Regresar
        </button>

    </div>

    <?php if (!empty($debug)): ?>
        <!-- Debug Info (solo si se envía) -->
        <div >
            <strong>Detalle técnico:</strong>
            <pre ><?= htmlspecialchars($debug) ?></pre>
        </div>
    <?php endif; ?>

</div>