<?php
$current = $_SERVER['REQUEST_URI'];
?>

<!-- Sidebar -->
<nav id="sidebar" class="d-md-block bg-dark sidebar collapse">

    <div class="position-sticky pt-3">

        <!-- Logo -->
        <div class="text-center mb-4">
            <a href="/" class="text-white text-decoration-none fw-bold fs-5">
                Mecsa KPIS
            </a>
        </div>

        <hr class="text-secondary">

        <!-- Navigation -->
        <ul class="nav flex-column">

            <li class="nav-item">
                <a class="nav-link text-white <?= $current === '/' ? 'active fw-bold' : '' ?>" href="/">
                    Inicio
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white <?= strpos($current, '/reportes') === 0 ? 'active fw-bold' : '' ?>" href="/reportes">
                    Reportes
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white <?= strpos($current, '/configuracion') === 0 ? 'active fw-bold' : '' ?>" href="/configuracion">
                    Configuración
                </a>
            </li>

        </ul>

        <hr class="text-secondary">

        <!-- Bottom -->
        <ul class="nav flex-column mt-auto">
            <li class="nav-item">
                <a class="nav-link text-danger" href="/?logout=1">
                    Cerrar sesión
                </a>
            </li>
        </ul>

    </div>

</nav>