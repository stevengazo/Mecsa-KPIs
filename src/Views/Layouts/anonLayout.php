<?php
/**
 * Layout anónimo
 * - Para login y páginas públicas
 * - Centrado vertical con Bootstrap y motion
 */
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistema KPIs' ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous">

    <!-- Toastify -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="/src/styles/main.css">
</head>

<body>

<main class="d-flex justify-content-center align-items-center">
    <!-- Card principal -->
    <div class="card-login animate__animated animate__fadeIn">
        <!-- Logo / Título -->
        <div class="mb-4">
            <h1 class="h3 mb-2"><?= $pageTitle ?? 'Sistema KPIs' ?></h1>
            <?php if (!empty($pageSubtitle)): ?>
                <p class="text-muted"><?= htmlspecialchars($pageSubtitle) ?></p>
            <?php endif; ?>
        </div>

        <!-- Contenido dinámico -->
        <?= $content ?>

        <!-- Footer -->
        <div class="mt-4 text-muted small">
            © <?= date('Y') ?> Sistema KPIs · Todos los derechos reservados
        </div>
    </div>
</main>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<?= \App\Core\View::section('scripts') ?>

</body>
</html>