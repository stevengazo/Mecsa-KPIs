<?php
/**
 * Layout anónimo
 * - Para login y páginas públicas
 * - Sin navbar autenticado
 * - Centrado vertical
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistema KPIs' ?></title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Fondo sutil profesional */
        body {
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">

    <!-- Contenedor principal -->
    <main class="flex-1 flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-md">

            <!-- Card principal -->
            <div class="bg-white rounded-2xl shadow-xl p-8">

                <!-- Logo / Título -->
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">
                        <?= $pageTitle ?? 'Sistema KPIs' ?>
                    </h1>

                    <?php if (!empty($pageSubtitle)): ?>
                        <p class="text-sm text-gray-500 mt-1">
                            <?= htmlspecialchars($pageSubtitle) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Contenido dinámico -->
                <?= $content ?>

            </div>

            <!-- Footer -->
            <div class="text-center text-xs text-gray-500 mt-6">
                © <?= date('Y') ?> Sistema KPIs · Todos los derechos reservados
            </div>

        </div>

    </main>

    <?= \App\Core\View::section('scripts') ?>

</body>
</html>