<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="/src/styles/main.css">
</head>
<body>

    <div class="login-page" style="min-height: 500px;">
        
        <div class="login-sidebar">
            <img src="/assets/logo.png" class="brand-logo" alt="Logo">
            <p class="brand-quote">
                "Excelencia técnica en cada solución industrial que entregamos."
            </p>
        </div>

        <div class="login-content">
            <div class="login-card">
                
                <div class="login-header">
                    <h1>Bienvenido</h1>
                    <p>Ingresa tus credenciales para continuar</p>
                </div>

                <form method="post" action="/dashboard">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Usuario / Email</label>
                        <input 
                            type="text" 
                            name="username"
                            class="form-control form-control-lg" 
                            placeholder="admin@grupomecsa.com"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Contraseña</label>
                        <input 
                            type="password" 
                            name="password"
                            class="form-control form-control-lg" 
                            placeholder="••••••••"
                            required
                        >
                    </div>

                    <button 
                        type="submit" 
                        class="btn btn-gm-primary w-100 py-3 fw-bold"
                    >
                        ACCEDER AL SISTEMA
                    </button>

                </form>

            </div>
        </div>

    </div>

</body>
</html>