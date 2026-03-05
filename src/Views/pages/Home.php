<?php
// views/pages/Home.php
?>

<h1>Dashboard KPIs</h1>

<!-- KPI Cards -->
<section>
    <div data-kpi="ventas">
        <h3>Total Ventas</h3>
        <p><?= $kpis['ventas'] ?? 0 ?></p>
    </div>
    <div data-kpi="clientes">
        <h3>Clientes Activos</h3>
        <p><?= $kpis['clientes'] ?? 0 ?></p>
    </div>
    <div data-kpi="tickets">
        <h3>Tickets Abiertos</h3>
        <p><?= $kpis['tickets'] ?? 0 ?></p>
    </div>
    <div data-kpi="ingresos">
        <h3>Ingresos Mensuales</h3>
        <p>$<?= number_format($kpis['ingresos'] ?? 0) ?></p>
    </div>
</section>

<!-- Charts -->
<section>
    <div>
        <h3>Ventas Mensuales</h3>
        <canvas id="ventasChart" height="200"></canvas>
    </div>

    <div>
        <h3>Clientes por Departamento</h3>
        <canvas id="clientesChart" height="200"></canvas>
    </div>
</section>

<script>
    // -------------------------
    // Configuración inicial Chart.js
    // -------------------------
    const chartVentasData = {
        labels: <?= json_encode($chartData['meses'] ?? ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun']) ?>,
        datasets: [{
            label: 'Ventas',
            data: <?= json_encode($chartData['ventas'] ?? [1200, 1900, 1500, 2200, 2400, 2000]) ?>,
            borderColor: 'rgba(34,197,94,1)',
            backgroundColor: 'rgba(34,197,94,0.2)',
            tension: 0.4
        }]
    };

    const chartClientesData = {
        labels: <?= json_encode($chartData['departamentos'] ?? ['Ventas', 'Soporte', 'Marketing', 'TI']) ?>,
        datasets: [{
            label: 'Clientes',
            data: <?= json_encode($chartData['clientes'] ?? [50, 30, 20, 40]) ?>,
            backgroundColor: ['#3B82F6', '#F59E0B', '#8B5CF6', '#10B981']
        }]
    };

    const ventasChart = new Chart(document.getElementById('ventasChart'), {
        type: 'line',
        data: chartVentasData,
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    const clientesChart = new Chart(document.getElementById('clientesChart'), {
        type: 'bar',
        data: chartClientesData,
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // -------------------------
    // Interactividad de KPI Cards
    // -------------------------
    const kpiCards = document.querySelectorAll('.kpi-card');

    kpiCards.forEach(card => {
        // Hover: efecto de sombreado
        card.addEventListener('mouseenter', () => {
            card.classList.add('shadow-xl', 'scale-105');
        });
        card.addEventListener('mouseleave', () => {
            card.classList.remove('shadow-xl', 'scale-105');
        });

        // Click: filtra gráfica (ejemplo)
        card.addEventListener('click', () => {
            const kpi = card.getAttribute('data-kpi');
            alert(`Filtrando gráfica por: ${kpi}`);
            // Aquí podrías actualizar los datos de la gráfica dinámicamente
            if (kpi === 'ventas') {
                ventasChart.data.datasets[0].data = chartVentasData.datasets[0].data.map(v => v + Math.floor(Math.random() * 200));
                ventasChart.update();
            } else if (kpi === 'clientes') {
                clientesChart.data.datasets[0].data = chartClientesData.datasets[0].data.map(v => v + Math.floor(Math.random() * 5));
                clientesChart.update();
            }
        });
    });
</script>