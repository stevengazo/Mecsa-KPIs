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

$supabase_url = getenv('SUPABASE_URL') ?: 'https://awhuzekjpoapamijlvua.supabase.co';

$supabase_key = getenv('SUPABASE_KEY') ?: 'sb_publishable_G6dRjvRfALqwuYaG1kew7w_Xud8hTgb';

/*
| Service Role Key
| SOLO backend. Nunca exponer en cliente.
*/
$supabase_service_role = getenv('SUPABASE_SERVICE_ROLE') ?: 'sb_secret_C-Z-MttzHCPnOR1y2Py4rw_VSsTvV_w';


/*
|--------------------------------------------------------------------------
| Environment Detection
|--------------------------------------------------------------------------
| Detecta si está en producción basado en dominio
*/

$is_production = false;

if (isset($_SERVER['HTTP_HOST'])) {
    $is_production = strpos($_SERVER['HTTP_HOST'], 'grupomecsa.net') !== false;
}


/*
|--------------------------------------------------------------------------
| Local Override (Solo Desarrollo)
|--------------------------------------------------------------------------
| Permite tener un archivo local.supabase.php
| que sobrescriba credenciales en entorno local
*/

$local_cfg = dirname(__DIR__) . '/local.supabase.php';

if (!$is_production && file_exists($local_cfg)) {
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