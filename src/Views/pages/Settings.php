<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/SupabaseConfig.php';
require_once __DIR__ . '/../../services/SupabaseClient.php';
require_once __DIR__ . '/../Components/ObjetiveCard.php';
require_once __DIR__ . '/../Components/AddObjetive.php';
require_once __DIR__ . '/../Components/ObjetiveTable.php';

use App\Config\SupabaseConfig;
use App\Services\SupabaseClient;

function GetData(): array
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

$objetives = GetData();
?>

<!-- Toggle moderno para alternar vistas -->
<div class="d-flex justify-content-center align-items-center my-4">
    <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" id="toggleView" onchange="toggleView()">
        <label class="form-check-label" for="toggleView" id="toggleLabel">Ver Cards</label>
    </div>
</div>

<!-- Contenedor de Cards -->
<div id="cardsContainer">
    <?php foreach ($objetives as $row) {
        renderObjetiveCard($row);
    } ?>
</div>

<!-- Contenedor de Tabla (inicialmente oculto) -->
<div id="tableContainer" style="display:none;">
    <?php renderObjetivosTable($objetives); ?>
</div>

<script>
function toggleView() {
    const isChecked = document.getElementById('toggleView').checked;
    const cards = document.getElementById('cardsContainer');
    const table = document.getElementById('tableContainer');
    const label = document.getElementById('toggleLabel');

    if(isChecked){
        // Mostrar tabla
        cards.style.display = 'none';
        table.style.display = 'block';
        label.textContent = 'Ver Tabla';
    } else {
        // Mostrar cards
        cards.style.display = 'block';
        table.style.display = 'none';
        label.textContent = 'Ver Cards';
    }
}
</script>

<style>
/* Ajustes de estilo para toggle */
.form-check-input {
    width: 3rem;
    height: 1.5rem;
    cursor: pointer;
}
.form-check-label {
    margin-left: 1rem;
    font-weight: 500;
    font-size: 1rem;
}
</style>