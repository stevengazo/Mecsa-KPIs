<?php
/**
 * Layout anónimo
 * - Para login y páginas públicas
 * - Centrado vertical básico sin Tailwind
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistema KPIs' ?></title>
</head>

<body >

    <!-- Contenedor principal -->
    <main >

        <!-- Card principal -->
        <div >

            <!-- Logo / Título -->
            <div >
                <h1 >
                    <?= $pageTitle ?? 'Sistema KPIs' ?>
                </h1>

                <?php if (!empty($pageSubtitle)): ?>
                    <p >
                        <?= htmlspecialchars($pageSubtitle) ?>
                    </p>
                <?php endif; ?>
            </div>

            <!-- Contenido dinámico -->
            <?= $content ?>

        </div>

        <!-- Footer -->
        <div >
            © <?= date('Y') ?> Sistema KPIs · Todos los derechos reservados
        </div>

    </main>

    <?= \App\Core\View::section('scripts') ?>

</body>
</html>