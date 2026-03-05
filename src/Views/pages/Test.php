<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/SupabaseConfig.php';
require_once __DIR__ . '/../../services/SupabaseClient.php';

use App\Config\SupabaseConfig;
use App\Services\SupabaseClient;

/**
 * -------------------------------------------------------
 * Test Supabase REST - Schema KPIS / Tabla Pregunta
 * -------------------------------------------------------
 * Formato visual: cards estilo Tailwind
 */

try {
    $config = new SupabaseConfig();
    $client = new SupabaseClient($config, true); // true = SERVICE_ROLE

    // SELECT * FROM KPIS.Pregunta
    $response = $client->select('Pregunta');

    echo '<div class="p-6 font-sans">';
    echo "<h1 class='text-2xl font-bold mb-4'>Sistema KPIs - Test Supabase</h1>";

    echo "<p><strong>Status HTTP:</strong> {$response['status']}</p>";

    if ($response['status'] !== 200) {
        echo "<div class='bg-red-100 border border-red-400 p-4 rounded mt-4'>";
        echo "<h3 class='font-semibold text-red-700 mb-2'>Error en la consulta</h3>";
        echo "<pre class='text-sm'>" . print_r($response['data'], true) . "</pre>";
        echo "</div>";
        exit;
    }

    echo "<h3 class='text-xl font-semibold mt-6 mb-2'>Resultados:</h3>";

    // Contenedor de cards
    echo "<div class='grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4'>";

    foreach ($response['data'] as $row) {
        echo "<div class='bg-white shadow-md rounded-lg p-4 border border-gray-200'>";
        echo "<h4 class='font-bold text-lg mb-2'>{$row['titulo']}</h4>";
        echo "<p><strong>ID:</strong> {$row['id']}</p>";
        echo "<p><strong>Creado:</strong> {$row['created_at']}</p>";
        echo "<p><strong>Departamento:</strong> " . ($row['departamento_id'] ?: 'N/A') . "</p>";
        echo "<p><strong>Categoria:</strong> {$row['categoria']}</p>";
        echo "<p><strong>Es Simple:</strong> " . ($row['es_simple'] ?: 'No') . "</p>";
        echo "<p><strong>Eliminado:</strong> " . ($row['deleted'] ? 'Sí' : 'No') . "</p>";
        echo "</div>";
    }

    echo "</div>"; // fin grid
    echo "</div>"; // fin contenedor principal

} catch (Throwable $e) {
    http_response_code(500);
    echo "<div class='bg-red-100 border border-red-400 p-4 rounded'>";
    echo "<h1 class='font-bold text-red-700'>Error en Test Supabase</h1>";
    echo "<pre>" . $e->getMessage() . "</pre>";
    echo "</div>";
}