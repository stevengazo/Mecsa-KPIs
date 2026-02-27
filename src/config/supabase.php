<?php
/**
 * Supabase Configuration File
 * -------------------------------------------------------
 * - Usa variables de entorno si existen
 * - Permite override local en desarrollo
 * - Nunca exponer service_role en frontend
 */

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Supabase Environment Variables
|--------------------------------------------------------------------------
| Se recomienda definir estas variables en:
| - Docker (.env + docker-compose)
| - Variables del servidor en producción
*/

$supabase_url = getenv('SUPABASE_URL') ?: 'Demo...';

$supabase_key = getenv('SUPABASE_KEY') ?: 'demo...';

/*
| Service Role Key
| SOLO backend. Nunca exponer en cliente.
*/
$supabase_service_role = getenv('SUPABASE_SERVICE_ROLE') ?: 'demo...';


/*
|--------------------------------------------------------------------------
| Environment Detection
|--------------------------------------------------------------------------
| Detecta si está en producción basado en dominio
*/

$is_production = false;

if (isset($_SERVER['HTTP_HOST'])) {
    echo "Host: " . $_SERVER['HTTP_HOST'] . "\n";
    $is_production = strpos($_SERVER['HTTP_HOST'], 'grupomecsa.net') !== false;
}



echo "Supabase URL: $supabase_url\n";
echo "Supabase Key: " . ($is_production ? '***' : $supabase_key) . "\n";
echo "Supabase Service Role: " . ($is_production ? '***' : $supabase_service_role) . "\n";

/*
|--------------------------------------------------------------------------
| Local Override (Solo Desarrollo)
|--------------------------------------------------------------------------
| Permite tener un archivo local.supabase.php
| que sobrescriba credenciales en entorno local
*/

$local_cfg = dirname(__DIR__) . '/local.supabase.php';

if (!$is_production && file_exists($local_cfg)) {
    echo "Cargando configuración local desde: $local_cfg\n";
    require_once $local_cfg;
}


/*
|--------------------------------------------------------------------------
| Validación Básica
|--------------------------------------------------------------------------
*/

if (empty($supabase_url) || empty($supabase_key)) {
    throw new RuntimeException('Supabase configuration is incomplete.');
}