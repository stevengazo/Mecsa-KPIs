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
            <nav class="navbar navbar-expand gm-navbar-top px-4 py-2 sticky-top">
                <div class="container-fluid p-0">
                    <div class="d-flex align-items-center">
                        <button id="sidebarToggle" class="btn btn-link text-white p-0 me-3" style="font-size:1.5rem;">
                            <i class="fas fa-bars"></i>
                        </button>
                        <span class="fw-bold text-white mb-0" style="font-size:1.1rem;">
                            KPIS <small class="opacity-50" style="font-size:0.65rem;">V1.1</small>
                        </span>
                    </div>
                    <div class="ms-auto d-flex align-items-center gap-3">
                        <div class="gm-user-info-premium text-white d-flex align-items-center gap-3">
                            <div class="text-end d-none d-sm-block">
                                <div class="fw-semibold lh-1" style="font-size:0.9rem;">Steven</div>
                                <div class="opacity-60" style="font-size:0.7rem;text-transform:uppercase;">ADMINISTRADOR</div>
                            </div>
                            <div class="user-avatar-gm">S</div>
                        </div>
                    </div>
                </div>
            </nav>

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