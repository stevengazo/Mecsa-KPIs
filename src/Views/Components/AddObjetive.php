<?php

require_once __DIR__ . '/../../config/SupabaseConfig.php';
require_once __DIR__ . '/../../services/SupabaseClient.php';

use App\Config\SupabaseConfig;
use App\Services\SupabaseClient;


function handleAddObjetive(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_objetivo'])) {

        try {

            $config = new SupabaseConfig();
            $client = new SupabaseClient($config, true);

            $data = [
                "titulo" => $_POST['titulo'] ?? '',
                "descripcion" => $_POST['descripcion'] ?? '',
                "categoria" => $_POST['categoria'] ?? '',
            ];

            $client->insert('Objetivo', $data);

            header("Location: /configuracion");
            exit;

        } catch (\Throwable $th) {

            echo "<div class='alert alert-danger'>Error: {$th->getMessage()}</div>";

        }
    }
}


function renderAddObjetive(): void
{
?>

<div class="d-flex justify-content-end mb-3">

    <button
        class="btn btn-gm-primary"
        data-bs-toggle="modal"
        data-bs-target="#modalNuevoObjetivo">

        + Nuevo Objetivo

    </button>

</div>


<div class="modal fade" id="modalNuevoObjetivo" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form method="POST">

                <div class="modal-header">

                    <h5 class="modal-title">Crear Objetivo</h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>


                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">Título</label>

                        <input
                            type="text"
                            name="titulo"
                            class="form-control"
                            required>

                    </div>


                    <div class="mb-3">

                        <label class="form-label">Descripción</label>

                        <textarea
                            name="descripcion"
                            class="form-control">
                        </textarea>

                    </div>


                    <div class="mb-3">

                        <label class="form-label">Categoría</label>

                        <input
                            type="text"
                            name="categoria"
                            class="form-control">

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button
                        type="submit"
                        name="crear_objetivo"
                        class="btn btn-success">
                        Guardar
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php
}