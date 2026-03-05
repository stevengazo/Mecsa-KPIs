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
require_once __DIR__  . '/core/View.php';

use App\Config\SupabaseConfig;
use App\Services\SupabaseClient;
use App\Core\View;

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
 * Definición de rutas
 * ------------------------------------------------------------
 * Router simple basado en switch.
 * Cada case representa una ruta accesible.
 */
switch ($uri) {

    case '/':
        View::render('login',[], 'anonLayout');
        break;
    case '/test':
        View::render('Test');
        break;

    default:
        http_response_code(404);
        View::render('ErrorPage');
}
