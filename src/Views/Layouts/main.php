<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Mi Aplicación' ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="/styles/main.min.css">
    <link rel="stylesheet" href="/styles/main-proyectos.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

</head>

<body class=" overflow-hidden">

    <div class="d-flex vh-100">

        <!-- SIDEBAR (ESTÁTICO) -->
        <?php require __DIR__ . '/../Components/SideBar.php'; ?>

        <!-- CONTENEDOR DERECHO -->
        <div class="flex-grow-1 d-flex flex-column">

            <!-- TOPBAR -->
            <header class="d-flex justify-content-between align-items-center py-3 border-bottom bg-white shadow-sm px-4">
                <div class="fw-semibold">
                    Bienvenido,
                    <?= htmlspecialchars($_SESSION['user']['email'] ?? 'Usuario'); ?>
                </div>
            </header>

            <!-- MAIN SCROLL -->
            <main class="flex-grow-1 overflow-auto p-4 bg-light">
                <?= $content ?>
            </main>

        </div>

    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>