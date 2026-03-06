<?php

declare(strict_types=1);

// Inicia sesión solo si no hay una activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/core/View.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/config/SupabaseConfig.php';
require_once __DIR__ . '/services/SupabaseClient.php';

use App\Core\View;
use App\Core\Auth;
use App\Config\SupabaseConfig;
use App\Services\SupabaseClient;

// Logout centralizado
if (isset($_GET['logout'])) {
    Auth::logout();
}

// Servicios
$config = new SupabaseConfig();
$supabase = new SupabaseClient($config);

// URI
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/') ?: '/';

// Router
switch ($uri) {

    // PUBLIC
    case '/':
        Auth::requireGuest();
        View::render('login', [], 'anonLayout');
        break;

    case '/test':
        View::render('Test', [], 'testLayout');
        break;

    // PRIVATE
    case '/main':
        Auth::requireAuth();
        View::render('Home');
        break;

    case '/Test':
        Auth::requireAuth();
        View::render('Test');
        break;

    case '/configuracion':
        Auth::requireAuth();
        View::render('Settings');
        break;


    case '/kpis':
        Auth::requireAuth();
        View::render('KPIS');
        break;

    case '/usuarios':
        Auth::requireAuth();
        View::render('Users');
        break;

    case '/reportes':
        Auth::requireAuth();
        View::render('Reports');
        break;


    case '/mi-perfil':
        Auth::requireAuth();
        View::render('MyProfile');
        break;

    default:
        http_response_code(404);
        View::render('ErrorPage');
        break;
}
