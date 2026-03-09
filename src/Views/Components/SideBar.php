<?php
$current = $_SERVER['REQUEST_URI'];
?>

<!-- Sidebar -->
<nav id="sidebar" class=" sidebar-gm " style="width:260px; height:100vh;">
    <!-- Logo -->
    <div class="sidebar-logo">
        <a href="/" class="d-inline-block">
            <img src="/assets/logo-GM.webp"
                class=""
                style="max-height:60px;"
                alt="Mecsa KPIS">
        </a>
    </div>

    <hr class="text-secondary">

    <div>
        <!-- Navigation -->
        <ul class="nav nav-pills flex-column mb-auto list-unstyled">

            <li class="nav-item">
                <a class="nav-link text-white <?= $current == '/' ? 'active' : '' ?>" href="/">
                    <i class="fa-solid fa-house me-2"></i>
                    Inicio
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white <?= strpos($current, '/reportes') === 0 ? 'active' : '' ?>" href="/reportes">
                    <i class="fa-solid fa-chart-line me-2"></i>
                    Reportes
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white <?= strpos($current, '/usuarios') === 0 ? 'active' : '' ?>" href="/usuarios">
                    <i class="fa-user me-2"></i>
                    Usuarios
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white <?= strpos($current, '/KPIS') === 0 ? 'active' : '' ?>" href="/KPIS">
                    <i class="fa-solid fa-chart-line me-2"></i>
                    KPIS
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white <?= strpos($current, '/configuracion') === 0 ? 'active' : '' ?>" href="/configuracion">
                    <i class="fa-solid fa-gear me-2"></i>
                    Configuración
                </a>
            </li>



        </ul>

        <hr class="text-secondary">

        <!-- Bottom -->
        <ul class="nav flex-column list-unstyled mt-auto">
            <li class="nav-item">
                <a class="nav-link bg-danger text-white rounded " href="/?logout=1">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>
                    Cerrar sesión
                </a>
            </li>
        </ul>

    </div>

</nav>