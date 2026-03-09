<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/SupabaseConfig.php';
require_once __DIR__ . '/../../services/SupabaseClient.php';
require_once __DIR__ . '/../Components/ObjetiveCard.php';
require_once __DIR__ . '/../Components/AddObjetive.php';
require_once __DIR__ . '/../Components/AddQuestion.php';
require_once __DIR__ . '/../Components/ObjetiveTable.php';
require_once __DIR__ . '/../Components/QuestionsTable.php';

use App\Config\SupabaseConfig;
use App\Services\SupabaseClient;

function GetDataObjetives(): array
{
    try {
        $config = new SupabaseConfig();
        $client = new SupabaseClient($config, true);

        $response = $client->select('Objetivo');
        return $response['data'] ?? [];
    } catch (\Throwable $th) {
        throw $th;
    }
}



function GetDataQuestion(): array
{
    try {
        $config = new SupabaseConfig();
        $client = new SupabaseClient($config, true);

        $response = $client->select('Pregunta');
        //  print_r($response);
        return $response['data'] ?? [];
    } catch (\Throwable $th) {
        throw $th;
    }
}


$objetives = GetDataObjetives();
$Questions = GetDataQuestion();
?>


<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-white p-2 rounded-circle shadow-sm text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
            <i class="fas fa-chart-bar fa-lg"></i>
        </div>
        <div>
            <h4 class="mb-0 fw-bold text-dark">Configuración</h4>
            <div class="small text-muted">Establece los KPIS y Preguntas por Usuario</div>
        </div>
    </div>
</div>


<div class="container-fluid py-3">

    <!-- TABS PRINCIPALES -->
    <ul class="nav nav-tabs mb-4">

        <li class="nav-item">
            <button class="nav-link active"
                data-bs-toggle="tab"
                data-bs-target="#objetivosTab">
                Objetivos
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link"
                data-bs-toggle="tab"
                data-bs-target="#preguntasTab">
                Preguntas
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link"
                data-bs-toggle="tab"
                data-bs-target="#asignacionesTab">
                Asignaciones
            </button>
        </li>

    </ul>


    <div class="tab-content">

        <!-- TAB OBJETIVOS -->
        <div class="tab-pane fade active show" id="objetivosTab">
            <!-- CONTROLES SUPERIORES -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-filter me-2"></i>Filtros
                        </h5>
                    </div>

                    <div class="row g-3 align-items-end">

                        <!-- BUSCAR OBJETIVO -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                Objetivo
                            </label>

                            <input
                                type="text"
                                id="searchInput"
                                class="form-control"
                                placeholder="Buscar objetivo..."
                                onkeyup="filterObjetives()">
                        </div>


                        <!-- CAMBIO DE VISTA -->
                        <div class="col-md-4">

                            <label class="form-label fw-semibold">
                                Vista
                            </label>

                            <div>
                                <ul class="nav nav-pills">

                                    <li class="nav-item">
                                        <button
                                            class="nav-link active"
                                            data-bs-toggle="tab"
                                            data-bs-target="#cardsView">
                                            Cards
                                        </button>
                                    </li>

                                    <li class="nav-item">
                                        <button
                                            class="nav-link"
                                            data-bs-toggle="tab"
                                            data-bs-target="#tableView">
                                            Tabla
                                        </button>
                                    </li>

                                </ul>
                            </div>

                        </div>


                        <!-- BOTON ACCION -->
                        <div class="col-md-4">

                            <label class="form-label fw-semibold">
                                Acciones
                            </label>

                            <div>
                                <?php renderAddObjetive(); ?>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- CONTENIDO DE VISTAS -->
            <div class=" card tab-content shadow-sm mb-4 p-2">

                <!-- CARDS -->
                <div class="tab-pane fade show active" id="cardsView">

                    <div
                        id="cardsContainer"
                        class="d-flex flex-wrap gap-3">

                        <?php foreach ($objetives as $row) {
                            renderObjetiveCard($row);
                        } ?>

                    </div>

                </div>


                <!-- TABLA -->
                <div class="tab-pane fade" id="tableView">

                    <div class="card shadow-sm">

                        <div class="card-body">

                            <?php renderObjetivosTable($objetives); ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- TAB PREGUNTAS -->
        <div class="tab-pane fade" id="preguntasTab">

            <div class="card shadow-sm">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h5 class="mb-0">
                            Preguntas
                        </h5>

                        <?php renderAddQuestion(); ?>

                    </div>

                    <?php renderQuestionsTable($Questions); ?>

                </div>

            </div>

        </div>



        <!-- TAB ASIGNACIONES -->
        <div class="tab-pane fade" id="asignacionesTab">

            <div class="card shadow-sm">

                <div class="card-body text-center text-muted">

                    <h5>
                        Módulo de Asignaciones
                    </h5>

                    <p class="mb-0">
                        Aquí se mostrarán las asignaciones de objetivos a usuarios.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>



<script>
    function filterObjetives() {

        const input = document.getElementById('searchInput').value.toLowerCase();

        const cards = document.querySelectorAll('#cardsContainer .objetive-card');

        cards.forEach(card => {

            const text = card.textContent.toLowerCase();

            card.style.display = text.includes(input) ?
                'block' :
                'none';
        });

        const rows = document.querySelectorAll('#tableContainer tbody tr');

        rows.forEach(row => {

            const text = row.textContent.toLowerCase();

            row.style.display = text.includes(input) ?
                '' :
                'none';
        });

    }
</script>