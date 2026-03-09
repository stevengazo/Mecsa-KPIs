<?php
// Se espera un arreglo como:
// $empleados = [
//     ["nombre" => "Juan Perez"],
//     ["nombre" => "Maria Lopez"]
// ];
?>

<div class="container mt-4">

    <h1 class="mb-4">
        Usuarios
    </h1>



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