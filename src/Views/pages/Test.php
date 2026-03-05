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
 * Prueba:
 *  - Conectividad HTTP
 *  - Permisos de schema
 *  - SELECT básico
 */

try {

    $config = new SupabaseConfig();

    /**
     * true = usa SERVICE_ROLE
     * false = usa ANON_KEY (requiere RLS configurado)
     */
    $client = new SupabaseClient($config, true);

    // SELECT * FROM KPIS.Pregunta
    $response = $client->select('Pregunta');

    echo "<h1>Test Supabase - KPIS.Pregunta</h1>";
    echo "<hr>";

    echo "<strong>Status HTTP:</strong> {$response['status']}<br><br>";

    if ($response['status'] !== 200) {
        echo "<pre>";
        print_r($response['data']);
        echo "</pre>";
        exit;
    }

    echo "<h3>Resultado:</h3>";
    echo "<pre>";
    print_r($response['data']);
    echo "</pre>";

} catch (Throwable $e) {

    http_response_code(500);

    echo "<h1>Error en Test Supabase</h1>";
    echo "<pre>";
    echo $e->getMessage();
    echo "</pre>";
}