<?php
// views/pages/Home.php


?>

<h1 class="text-2xl font-bold mb-6">Dashboard KPIs</h1>

<!-- KPI Cards -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white shadow-md rounded-lg p-4 border border-gray-200">
        <h3 class="text-gray-500 text-sm">Total Ventas</h3>
        <p class="text-2xl font-bold text-green-600"><?= $kpis['ventas'] ?? 0 ?></p>
    </div>
    <div class="bg-white shadow-md rounded-lg p-4 border border-gray-200">
        <h3 class="text-gray-500 text-sm">Clientes Activos</h3>
        <p class="text-2xl font-bold text-blue-600"><?= $kpis['clientes'] ?? 0 ?></p>
    </div>
    <div class="bg-white shadow-md rounded-lg p-4 border border-gray-200">
        <h3 class="text-gray-500 text-sm">Tickets Abiertos</h3>
        <p class="text-2xl font-bold text-yellow-600"><?= $kpis['tickets'] ?? 0 ?></p>
    </div>
    <div class="bg-white shadow-md rounded-lg p-4 border border-gray-200">
        <h3 class="text-gray-500 text-sm">Ingresos Mensuales</h3>
        <p class="text-2xl font-bold text-purple-600">$<?= number_format($kpis['ingresos'] ?? 0) ?></p>
    </div>
</section>

<!-- Charts -->
<section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white shadow-md rounded-lg p-4 border border-gray-200">
        <h3 class="text-lg font-semibold mb-4">Ventas Mensuales</h3>
        <canvas id="ventasChart" height="200"></canvas>
    </div>

    <div class="bg-white shadow-md rounded-lg p-4 border border-gray-200">
        <h3 class="text-lg font-semibold mb-4">Clientes por Departamento</h3>
        <canvas id="clientesChart" height="200"></canvas>
    </div>
</section>

<script>
    // Ventas Mensuales - Line Chart
    const ctxVentas = document.getElementById('ventasChart').getContext('2d');
    const ventasChart = new Chart(ctxVentas, {
        type: 'line',
        data: {
            labels: <?= json_encode($chartData['meses'] ?? ['Ene','Feb','Mar','Abr','May','Jun']) ?>,
            datasets: [{
                label: 'Ventas',
                data: <?= json_encode($chartData['ventas'] ?? [1200,1900,1500,2200,2400,2000]) ?>,
                borderColor: 'rgba(34,197,94,1)',
                backgroundColor: 'rgba(34,197,94,0.2)',
                tension: 0.4
            }]
        },
        options: { responsive:true, scales:{y:{beginAtZero:true}} }
    });

    // Clientes por Departamento - Bar Chart
    const ctxClientes = document.getElementById('clientesChart').getContext('2d');
    const clientesChart = new Chart(ctxClientes, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chartData['departamentos'] ?? ['Ventas','Soporte','Marketing','TI']) ?>,
            datasets: [{
                label: 'Clientes',
                data: <?= json_encode($chartData['clientes'] ?? [50,30,20,40]) ?>,
                backgroundColor: ['#3B82F6','#F59E0B','#8B5CF6','#10B981']
            }]
        },
        options: { responsive:true, scales:{y:{beginAtZero:true}} }
    });
</script>


