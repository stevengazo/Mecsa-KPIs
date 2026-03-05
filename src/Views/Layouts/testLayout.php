<?php
// views/layouts/testLayout.php
?>
<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $title ?? 'Test Layout' ?></title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="d-flex flex-column min-vh-100 bg-light">

<!-- Header -->
<header class="bg-dark text-white py-3 shadow-sm">
    <div class="container">
        <h1 class="h4 mb-0">
            <?= $headerTitle ?? 'Sistema de Pruebas' ?>
        </h1>
    </div>
</header>

<!-- Main -->
<main class="flex-grow-1 py-4">
    <div class="container">

        <?= $content ?? '' ?>

    </div>
</main>

<!-- Footer -->
<footer class="bg-white border-top py-3">
    <div class="container text-center text-muted small">
        &copy; <?= date('Y') ?> Sistema KPIs - Test Layout
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>