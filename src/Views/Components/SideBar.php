<?php
$current = $_SERVER['REQUEST_URI'];
?>

<aside id="sidebar">

    <!-- Logo -->
    <div>
        Mecsa KPIS
    </div>

    <!-- Navigation -->
    <nav>

        <a href="/">
            🏠 <span>Inicio</span>
        </a>

        <a>
            📊 <span>Reportes</span>
        </a>

        <a href="/reportes">
            📈 <span>Reportes</span>
        </a>

        <a href="/configuracion">
            ⚙️ <span>Configuración</span>
        </a>

    </nav>

    <!-- Bottom Section -->
    <div>
        <a href="/?logout=1">
            Cerrar sesión
        </a>
    </div>

</aside>