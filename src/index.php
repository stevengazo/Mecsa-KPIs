<?php

declare(strict_types=1);

require_once __DIR__ . '/config/supabase.php';

try {
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>KPI Test - Estado</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #f1f5f9;
        }

        .card {
            background: #111827;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }

        .status {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .success {
            color: #22c55e;
        }

        h1 {
            margin: 0 0 15px;
            font-size: 26px;
        }

        p {
            margin: 0;
            color: #94a3b8;
            font-size: 15px;
        }

        .footer {
            margin-top: 25px;
            font-size: 12px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="status success">✔</div>
        <h1>Aplicación iniciada correctamente</h1>
        <p>Conexión a configuración cargada desde <strong>supabase.php</strong>.</p>
        <div class="footer">
            Entorno PHP Vanilla + Docker
        </div>
    </div>
</body>
</html>
<?php
} catch (Throwable $e) {
    http_response_code(500);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error - KPI Test</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: linear-gradient(135deg, #7f1d1d, #1e293b);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #f8fafc;
        }

        .card {
            background: #1f2937;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }

        .status {
            font-size: 48px;
            margin-bottom: 15px;
            color: #ef4444;
        }

        h1 {
            margin: 0 0 15px;
            font-size: 26px;
        }

        p {
            margin: 0;
            color: #cbd5e1;
            font-size: 14px;
            word-break: break-word;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="status">✖</div>
        <h1>Error en la aplicación</h1>
        <p><?= htmlspecialchars($e->getMessage()) ?></p>
    </div>
</body>
</html>
<?php
}
?>