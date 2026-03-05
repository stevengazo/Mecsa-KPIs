<?php

declare(strict_types=1);

// Inicia sesión solo si no hay una activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../core/Auth.php';

use App\Core\Auth;

require_once __DIR__ . '/../../config/SupabaseConfig.php';

use App\Config\SupabaseConfig;

$error = null;

// Redirige si ya está logueado
if (Auth::check()) {
    header('Location: /main');
    exit;
}

// POST login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $error = "Debe completar todos los campos.";
    } else {

        $url = rtrim(getenv('SUPABASE_URL'), '/') . '/auth/v1/token?grant_type=password';
        $anonKey = getenv('SUPABASE_ANON_KEY');

        $payload = json_encode(['email' => $email, 'password' => $password]);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => [
                "apikey: {$anonKey}",
                "Content-Type: application/json"
            ]
        ]);

        $response = curl_exec($ch);

        if ($response === false) {
            $error = "Error de conexión: " . curl_error($ch);
        } else {
            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $data = json_decode($response, true);

            if ($status === 200 && isset($data['access_token'])) {

                session_regenerate_id(true);

                $_SESSION['access_token']  = $data['access_token'];
                $_SESSION['refresh_token'] = $data['refresh_token'];

                // ⚡ Manejo seguro de expires_at
                $_SESSION['expires_at'] = is_numeric($data['expires_at'])
                    ? (int)$data['expires_at']
                    : strtotime($data['expires_at']);

                $_SESSION['user'] = $data['user'];

                header("Location: /main");
                exit;
            } else {
                $error = $data['error_description'] ?? $data['error'] ?? "Credenciales inválidas.";
            }
        }

        curl_close($ch);
    }
}
?>

<!-- HTML LOGIN -->
<div class="flex items-center justify-center p-2 px-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Iniciar sesión</h2>
            <p class="text-gray-500 text-sm mt-1">Accede al sistema de KPIs</p>
        </div>

        <?php if ($error): ?>
            <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 text-sm">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" required
                    class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" required
                    class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <button type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
                Entrar
            </button>
        </form>
    </div>
</div>