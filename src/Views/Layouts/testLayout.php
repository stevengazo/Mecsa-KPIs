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
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-blue-600 text-white p-4 shadow-md">
        <h1 class="text-xl font-bold"><?= $headerTitle ?? 'Sistema de Pruebas' ?></h1>
    </header>

    <!-- Main content -->
    <main class="flex-1 p-6">
        <?= $content ?? '' ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-200 text-gray-700 p-4 text-center">
        &copy; <?= date('Y') ?> Sistema KPIs - Test Layout
    </footer>

</body>
</html>