<?php
// views/pages/Home.php
?>

<h1 class="mb-4 fw-bold">Dashboard KPIs</h1>

<!-- KPI Cards -->
<section class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="card kpi-card border-0 shadow-sm h-100" data-kpi="ventas">
            <div class="card-body">
                <h6 class="text-muted">Total Ventas</h6>
                <h3 class="fw-bold text-success">
                    <?= $kpis['ventas'] ?? 0 ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card kpi-card border-0 shadow-sm h-100" data-kpi="clientes">
            <div class="card-body">
                <h6 class="text-muted">Clientes Activos</h6>
                <h3 class="fw-bold text-primary">
                    <?= $kpis['clientes'] ?? 0 ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card kpi-card border-0 shadow-sm h-100" data-kpi="tickets">
            <div class="card-body">
                <h6 class="text-muted">Tickets Abiertos</h6>
                <h3 class="fw-bold text-warning">
                    <?= $kpis['tickets'] ?? 0 ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card kpi-card border-0 shadow-sm h-100" data-kpi="ingresos">
            <div class="card-body">
                <h6 class="text-muted">Ingresos En KPIS</h6>
                <h3 class="fw-bold text-dark">
                    $<?= number_format($kpis['ingresos'] ?? 0) ?>
                </h3>
            </div>
        </div>
    </div>

</section>


<!-- Charts -->
<section class="row g-4">

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-3 rounded-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Ventas Mensuales</h5>
                <canvas id="ventasChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3 rounded-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Clientes por Departamento</h5>
                <canvas id="clientesChart" height="120"></canvas>
            </div>
        </div>
    </div>

</section>


<style>
/* Animación simple para KPI cards */
.kpi-card {
    cursor: pointer;
    transition: transform .2s ease, box-shadow .2s ease;
}

.kpi-card:hover {
    transform: translateY(-4px);
}
</style>


<script>

const chartVentasData = {
    labels: <?= json_encode($chartData['meses'] ?? ['Ene','Feb','Mar','Abr','May','Jun']) ?>,
    datasets: [{
        label: 'Ventas',
        data: <?= json_encode($chartData['ventas'] ?? [1200,1900,1500,2200,2400,2000]) ?>,
        borderColor: 'rgba(25,135,84,1)',
        backgroundColor: 'rgba(25,135,84,0.2)',
        tension: 0.4
    }]
};

const chartClientesData = {
    labels: <?= json_encode($chartData['departamentos'] ?? ['Ventas','Soporte','Marketing','TI']) ?>,
    datasets: [{
        label: 'Clientes',
        data: <?= json_encode($chartData['clientes'] ?? [50,30,20,40]) ?>,
        backgroundColor: ['#0d6efd','#ffc107','#6f42c1','#198754']
    }]
};

const ventasChart = new Chart(document.getElementById('ventasChart'), {
    type: 'line',
    data: chartVentasData,
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});

const clientesChart = new Chart(document.getElementById('clientesChart'), {
    type: 'bar',
    data: chartClientesData,
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});


const kpiCards = document.querySelectorAll('.kpi-card');

kpiCards.forEach(card => {

    card.addEventListener('click', () => {

        const kpi = card.getAttribute('data-kpi');

        if (kpi === 'ventas') {

            ventasChart.data.datasets[0].data =
                chartVentasData.datasets[0].data.map(v => v + Math.floor(Math.random()*200));

            ventasChart.update();

        }

        if (kpi === 'clientes') {

            clientesChart.data.datasets[0].data =
                chartClientesData.datasets[0].data.map(v => v + Math.floor(Math.random()*5));

            clientesChart.update();

        }

    });

});

</script>