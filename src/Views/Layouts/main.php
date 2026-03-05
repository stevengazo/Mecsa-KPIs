<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Mi Aplicación' ?></title>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <div>

        <!-- Sidebar -->
        <?php require __DIR__ . '/../Components/SideBar.php'; ?>

        <!-- Main Content -->
        <div>

            <!-- Topbar -->
            <header>
                <div>

                    <!-- Mobile toggle -->
                    <button id="sidebar-toggle">
                        ☰
                    </button>

                    <div>
                        Bienvenido, <?= htmlspecialchars($_SESSION['user']['email'] ?? 'Usuario'); ?>
                    </div>

                </div>
            </header>

            <!-- Page Content -->
            <main>
                <div>
                    <?= $content ?>
                </div>
            </main>

        </div>

    </div>

    <!-- Sidebar Toggle Script -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebar-toggle');

        toggleBtn.addEventListener('click', () => {
            if(sidebar) {
                sidebar.style.display = sidebar.style.display === 'none' ? 'block' : 'none';
            }
        });
    </script>

</body>

</html>