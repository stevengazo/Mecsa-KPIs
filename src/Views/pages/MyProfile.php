<?php
declare(strict_types=1);

require_once __DIR__ . '/../../core/Auth.php';
use App\Core\Auth;

// Inicia sesión si no hay ninguna activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica que el usuario esté logueado
Auth::requireAuth();

// Obtener información del usuario desde la sesión
$user = $_SESSION['user'] ?? null;

if (!$user) {
    // Por seguridad, si no hay info, cerramos sesión
    Auth::logout();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
    <h1 class="text-2xl font-bold mb-4">Mi Perfil</h1>

    <div class="space-y-3">
        <div>
            <strong>Nombre:</strong>
            <span><?= htmlspecialchars($user['user_metadata']['full_name'] ?? 'Sin nombre') ?></span>
        </div>
        <div>
            <strong>Email:</strong>
            <span><?= htmlspecialchars($user['email'] ?? 'Sin email') ?></span>
        </div>
        <div>
            <strong>ID de Usuario:</strong>
            <span><?= htmlspecialchars($user['id'] ?? '-') ?></span>
        </div>
        <div>
            <strong>Fecha de registro:</strong>
            <span><?= htmlspecialchars($user['created_at'] ?? '-') ?></span>
        </div>
    </div>
    
</div>

</body>
</html>