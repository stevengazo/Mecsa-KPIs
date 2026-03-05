<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error 404 - Página no encontrada</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-card {
            border-radius: 1rem;
        }
        .error-code {
            font-size: 6rem;
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="container text-center">
    <div class="card shadow-lg p-5 error-card">
        <div class="card-body">
            <div class="error-code text-danger">404</div>
            <h1 class="mb-3">Página no encontrada</h1>
            <p class="text-muted mb-4">
                Lo sentimos, la página que estás buscando no existe o fue movida.
            </p>

            <div class="d-flex justify-content-center gap-3">
                <a href="/" class="btn btn-primary">
                    Volver al inicio
                </a>
                <button onclick="history.back()" class="btn btn-outline-secondary">
                    Regresar
                </button>
            </div>
        </div>
    </div>

    <p class="text-white mt-4 small">
        © 2026 - Tu Empresa
    </p>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>