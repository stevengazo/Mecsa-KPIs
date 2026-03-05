<?php
$current = $_SERVER['REQUEST_URI'];
?>

<aside id="sidebar"
       class="bg-slate-900 text-gray-200 w-64 space-y-6 py-6 px-4
              absolute inset-y-0 left-0 transform -translate-x-full
              md:relative md:translate-x-0 transition duration-200 ease-in-out">

    <!-- Logo -->
    <div class="text-white text-xl font-semibold px-2">
        Mecsa KPIS
    </div>

    <!-- Navigation -->
    <nav class="mt-6 space-y-2 text-sm">

        <a href="/"
           class="flex items-center px-3 py-2 rounded-lg transition
           <?= $current === '/' ? 'bg-slate-700 text-white' : 'hover:bg-slate-800' ?>">
            🏠 <span class="ml-3">Inicio</span>
        </a>

        <a href="/main"
           class="flex items-center px-3 py-2 rounded-lg transition
           <?= str_starts_with($current, '/reportes') ? 'bg-slate-700 text-white' : 'hover:bg-slate-800' ?>">
            📊 <span class="ml-3">Reportes</span>
        </a>

        <a href="/reportes"
           class="flex items-center px-3 py-2 rounded-lg hover:bg-slate-800 transition">
            📈 <span class="ml-3">Reportes</span>
        </a>

        <a href="/configuracion"
           class="flex items-center px-3 py-2 rounded-lg hover:bg-slate-800 transition">
            ⚙️ <span class="ml-3">Configuración</span>
        </a>

    </nav>

    <!-- Bottom Section -->
    <div class="absolute bottom-6 left-4 right-4">
        <a href="/?logout=1"
           class="block text-center bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg transition">
            Cerrar sesión
        </a>
    </div>

</aside>