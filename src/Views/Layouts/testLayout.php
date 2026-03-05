<?php
// views/layouts/testLayout.php
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Test Layout' ?></title>
    <!-- Tailwind CDN -->
</head>

<body>

    <!-- Header -->
    <header>
        <h1><?= $headerTitle ?? 'Sistema de Pruebas' ?></h1>
    </header>

    <!-- Main content -->
    <main>
        <?= $content ?? '' ?>
    </main>

    <!-- Footer -->
    <footer>
        &copy; <?= date('Y') ?> Sistema KPIs - Test Layout
    </footer>

</body>

</html>