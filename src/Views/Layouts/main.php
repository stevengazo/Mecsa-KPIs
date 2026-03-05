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

<!-- Toastify -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

<!-- Main CSS -->
<link rel="stylesheet" href="/src/styles/main.css">

<!-- ChartJS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="container-fluid">
<div class="row min-vh-100">

    <!-- SIDEBAR DESKTOP -->
    <nav class="col-md-3 col-lg-2 d-none d-md-block bg-dark p-0">

        <?php require __DIR__ . '/../Components/SideBar.php'; ?>

    </nav>

    <!-- SIDEBAR MOBILE -->
    <div class="offcanvas offcanvas-start bg-dark text-white d-md-none"
         tabindex="-1"
         id="sidebarMobile">

        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Menú</h5>

            <button type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="offcanvas">
            </button>
        </div>

        <div class="offcanvas-body p-0">
            <?php require __DIR__ . '/../Components/SideBar.php'; ?>
        </div>

    </div>

    <!-- MAIN -->
    <div class="col-md-9 col-lg-10 d-flex flex-column p-0 h-full>

        <!-- TOPBAR -->
        <header class="d-flex justify-content-between align-items-center py-3 border-bottom bg-white shadow-sm px-4">

            <!-- botón móvil -->
            <button class="btn btn-outline-secondary d-md-none"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarMobile">
                <i class="fas fa-bars"></i>
            </button>

            <div class="fw-semibold">
                Bienvenido,
                <?= htmlspecialchars($_SESSION['user']['email'] ?? 'Usuario'); ?>
            </div>

        </header>

        <!-- CONTENT -->
        <main class="flex-grow-1 p-4 bg-light overflow-auto h-100 ">

            <?= $content ?>

        </main>

    </div>

</div>
</div>

<!-- JS Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Toastify -->
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

</body>
</html>