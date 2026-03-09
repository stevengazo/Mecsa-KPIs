<?php


// Se espera un arreglo como:
// $empleados = [
//     ["nombre" => "Juan Perez"],
//     ["nombre" => "Maria Lopez"]
// ];
?>


<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-white p-2 rounded-circle shadow-sm text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
            <i class="fas fa-chart-bar fa-lg"></i>
        </div>
        <div>
            <h4 class="mb-0 fw-bold text-dark">Usuario</h4>
            <div class="small text-muted">Usuarios Existentes</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="car card-body p-4">
        <div class="table-gm-container shadow-none border-0">
            <table class="table table-striped table-bordered align-middle">

                <thead class="colors-gm-primary text-white">
                    <tr>
                        <th>
                            Nombre de empleado
                        </th>

                        <th style="width:200px;">
                            Acciones
                        </th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($empleados)): ?>

                        <tr>
                            <td colspan="2" class="text-center">
                                No hay empleados registrados
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($empleados as $empleado): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($empleado['nombre']); ?>
                                </td>

                                <td>

                                    <button class="btn btn-sm btn-primary">
                                        Ver
                                    </button>

                                    <button class="btn btn-sm btn-warning">
                                        Editar
                                    </button>

                                    <button class="btn btn-sm btn-danger">
                                        Eliminar
                                    </button>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>
    </div>

</div>