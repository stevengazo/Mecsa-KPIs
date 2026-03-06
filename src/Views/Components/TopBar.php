 <?php
 
 <!-- TOPBAR -->
        <header class="d-flex justify-content-between align-items-center py-3 border-bottom bg-white shadow-sm px-4">

            <!-- botón móvil -->
            <button class="btn btn-outline-secondary d-md-none"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarMobile">
                <i class="fas fa-bars"></i>
            </button>

            <div class="fw-semibold">
                Bienvenido,
                <?= htmlspecialchars($_SESSION['user']['email'] ?? 'Usuario'); ?>
            </div>

        </header>