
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

<div class="text-center py-12">

    <!-- Código -->
    <h1 class="text-6xl font-bold text-slate-800 mb-4">
        <?= htmlspecialchars($code) ?>
    </h1>

    <!-- Mensaje principal -->
    <p class="text-xl text-gray-600 mb-6">
        <?= htmlspecialchars($message) ?>
    </p>

    <!-- Ilustración simple -->
    <div class="text-7xl mb-6">
        🚫
    </div>

    <!-- Botones -->
    <div class="flex justify-center space-x-4">

        <a href="/"
           class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-3 rounded-lg shadow transition">
            Volver al inicio
        </a>

        <button onclick="history.back()"
                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg transition">
            Regresar
        </button>

    </div>

    <?php if (!empty($debug)): ?>
        <!-- Debug Info (solo si se envía) -->
        <div class="mt-10 text-left max-w-3xl mx-auto bg-gray-100 p-4 rounded-lg text-sm text-gray-700 overflow-auto">
            <strong>Detalle técnico:</strong>
            <pre class="mt-2 whitespace-pre-wrap"><?= htmlspecialchars($debug) ?></pre>
        </div>
    <?php endif; ?>

</div>