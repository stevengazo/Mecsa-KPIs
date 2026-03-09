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

<div>

    <!-- TABS PRINCIPALES -->
    <ul class="nav nav-tabs mb-4" id="mainTabs">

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

    <!-- TABS -->
    <div class="tab-content">

        <!-- TAB OBJETIVOS -->
        <div class="tab-pane fade show active" id="objetivosTab">

            <div class="mb-3">

                <!-- FILA SUPERIOR -->
                <div class="d-flex justify-content-between align-items-center gap-3">

                    <!-- BUSCADOR -->
                    <div class="flex-grow-1">
                        <input type="text"
                            id="searchInput"
                            class="form-control"
                            placeholder="Buscar objetivo..."
                            onkeyup="filterObjetives()">
                    </div>

                    <!-- BOTON -->
                    <div>
                        <?php renderAddObjetive(); ?>
                    </div>

                </div>

                <!-- TABS DE VISTA -->
                <div class="d-flex justify-content-center mt-3">

                    <ul class="nav nav-pills">

                        <li class="nav-item">
                            <button class="nav-link active"
                                data-bs-toggle="tab"
                                data-bs-target="#cardsView">
                                Cards
                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link"
                                data-bs-toggle="tab"
                                data-bs-target="#tableView">
                                Tabla
                            </button>
                        </li>

                    </ul>

                </div>

            </div>




            <div class="tab-content">

                <!-- CARDS -->
                <div class="tab-pane fade show active"
                    id="cardsView">

                    <div id="cardsContainer">
                        <?php foreach ($objetives as $row) {
                            renderObjetiveCard($row);
                        } ?>
                    </div>
                </div>

                <!-- TABLA -->
                <div class="tab-pane fade"
                    id="tableView">

                    <div id="tableContainer">
                        <?php renderObjetivosTable($objetives); ?>
                    </div>

                </div>

            </div>

        </div>


        <!-- TAB PREGUNTAS -->
        <div class="tab-pane fade" id="preguntasTab">

            <div class="p-4 text-center text-muted">

                <!-- BOTON -->
                <div>
                    <?php renderAddQuestion(); ?>
                </div>


                <!-- TABLA -->

                <?php renderQuestionsTable($Questions); ?>


            </div>


        </div>

    </div>


    <!-- TAB ASIGNACIONES -->
    <div class="tab-pane fade" id="asignacionesTab">

        <div class="p-4 text-center text-muted">
            <h5>Módulo de Asignaciones</h5>
            <p>Aquí se mostrarán las asignaciones de objetivos a usuarios.</p>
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