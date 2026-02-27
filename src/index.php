<?php

declare(strict_types=1);

require_once __DIR__ . '/config/SupabaseConfig.php';
require_once __DIR__ . '/services/SupabaseClient.php';

use App\Config\SupabaseConfig;
use App\Services\SupabaseClient;

try {

    $config = new SupabaseConfig();
    $supabase = new SupabaseClient($config);

    $objetivos = $supabase->request(
    'GET',
    'Objetivo',
    [],
    false,
    'KPIS'
);

print_r($objetivos);

    // ejemplo de prueba
    // $data = $supabase->request('GET', 'projects');

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>KPI Test - Estado</title>
</head>
<body>
    <h1>Aplicación iniciada correctamente ✔</h1>
    <p>Configuración cargada mediante clase SupabaseConfig</p>
</body>
</html>
<?php

} catch (Throwable $e) {

    http_response_code(500);
    echo "<h1>Error</h1>";
    echo htmlspecialchars($e->getMessage());
}