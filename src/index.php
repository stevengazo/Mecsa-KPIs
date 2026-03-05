<?php

/**
 * ------------------------------------------------------------
 * Front Controller / Router principal
 * ------------------------------------------------------------
 * 
 * Punto único de entrada de la aplicación.
 * 
 * Responsabilidades:
 * - Inicializar sesión
 * - Cargar configuración y servicios
 * - Resolver la ruta solicitada
 * - Delegar la vista correspondiente
 * - Manejar errores 404
 * 
 * Arquitectura actual: Router básico basado en switch.
 */

declare(strict_types=1);

/**
 * ------------------------------------------------------------
 * Inicialización de sesión
 * ------------------------------------------------------------
 * Se inicia la sesión para permitir autenticación,
 * manejo de tokens y persistencia de datos por usuario.
 */
session_start();

/**
 * ------------------------------------------------------------
 * Carga de dependencias principales
 * ------------------------------------------------------------
 * Se importan las clases necesarias para:
 * - Configuración de Supabase
 * - Cliente de comunicación con Supabase
 */
require_once __DIR__ . '/config/SupabaseConfig.php';
require_once __DIR__ . '/services/SupabaseClient.php';

use App\Config\SupabaseConfig;
use App\Services\SupabaseClient;

/**
 * ------------------------------------------------------------
 * Inicialización de servicios
 * ------------------------------------------------------------
 * Se instancia la configuración y el cliente.
 * Esto permite que cualquier vista pueda utilizar
 * la conexión a Supabase si se expone posteriormente.
 */
$config = new SupabaseConfig();
$supabase = new SupabaseClient($config);

/**
 * ------------------------------------------------------------
 * Resolución de URI
 * ------------------------------------------------------------
 * Se obtiene la ruta solicitada por el navegador.
 * 
 * Ejemplos:
 *  http://localhost/          → /
 *  http://localhost/main      → /main
 */
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

/**
 * Normalización:
 * - Elimina trailing slash
 * - Garantiza que la raíz sea "/"
 */
$uri = rtrim($uri, '/') ?: '/';

/**
 * ------------------------------------------------------------
 * Función auxiliar para cargar vistas
 * ------------------------------------------------------------
 * @param string $file Nombre del archivo dentro de /pages
 */
function view(string $file): void
{
    require __DIR__ . "/pages/{$file}.php";
}

/**
 * ------------------------------------------------------------
 * Definición de rutas
 * ------------------------------------------------------------
 * Router simple basado en switch.
 * Cada case representa una ruta accesible.
 */
switch ($uri) {

    /**
     * Ruta: /
     * Vista: login.php
     */
    case '/':
        view('login');
        break;

    /**
     * Ruta: /main
     * Vista: main.php
     */
    case '/main':
        view('main');
        break;

    /**
     * Ruta: /logout
     * Acción: redirección al login
     * (Destrucción de sesión comentada temporalmente)
     */
    case '/logout':
        // session_destroy(); // Activar cuando exista autenticación real
        header('Location: /');
        exit;

    /**
     * Ruta no definida
     * Respuesta HTTP 404
     */
    default:
        http_response_code(404);
        view('ErrorPage');
}