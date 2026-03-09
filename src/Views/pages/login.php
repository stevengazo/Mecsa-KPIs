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

<div class="login-container" >

    <div class="brand-section">
        <img src="../../assets/logo-GM.webp" class="brand-logo" alt="Logo">
        <p class="brand-quote">"Excelencia técnica en cada solución industrial que entregamos."</p>
    </div>
    <div class="login-section">
        <div class="login-card">
            <div class="login-header">
                <h2>Bienvenido</h2>
                <p>Ingresa tus credenciales para continuar</p>
            </div>
            <?php if ($error): ?>
                <div>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" class="space-y-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email" class="form-control form-control-lg" placeholder="admin@grupomecsa.com" required>
                </div>

                  <div class="mb-4">
                    <label class="form-label fw-bold">Password</label>
                    <input type="password" name="password" class="form-control form-control-lg" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-gm-primary rounded-pill px-4 fw-bold shadow-sm">
                    Entrar
                </button>
            </form>
        </div>
    </div>
</div>

