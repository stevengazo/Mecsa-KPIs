<?php

require_once __DIR__ . '/../../config/SupabaseConfig.php';
require_once __DIR__ . '/../../services/SupabaseClient.php';

use App\Config\SupabaseConfig;
use App\Services\SupabaseClient;


/*
|--------------------------------------------------------------------------
| HANDLER AJAX
|--------------------------------------------------------------------------
*/

function handleAddQuestion(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_pregunta'])) {

        header('Content-Type: application/json');

        try {

            $config = new SupabaseConfig();
            $client = new SupabaseClient($config, true);

            $data = [
                "titulo" => $_POST['titulo'] ?? '',
                "categoria" => $_POST['categoria'] ?? '',
                "departamento_id" => $_POST['departamento_id'] ?: null,
                "es_simple" => isset($_POST['es_simple']),
                "deleted" => false
            ];

            $response = $client->insert('Pregunta', $data);

            echo json_encode([
                "success" => true,
                "response" => $response
            ]);

        } catch (\Throwable $th) {

            echo json_encode([
                "success" => false,
                "error" => $th->getMessage()
            ]);

        }

        exit;
    }
}


/*
|--------------------------------------------------------------------------
| COMPONENTE UI
|--------------------------------------------------------------------------
*/

function renderAddQuestion(): void
{
?>

<div class="d-flex justify-content-end mb-3">

    <button
        class="btn btn-gm-primary rounded-pill px-4 fw-bold shadow-sm"
        data-bs-toggle="modal"
        data-bs-target="#modalNuevaPregunta">

        + Nueva Pregunta

    </button>

</div>


<div class="modal fade" id="modalNuevaPregunta" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form id="formNuevaPregunta">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Crear Pregunta
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>


                <div class="modal-body">

                    <div id="questionAlert"></div>

                    <div class="mb-3">

                        <label class="form-label">
                            Pregunta
                        </label>

                        <input
                            type="text"
                            name="titulo"
                            class="form-control"
                            required>

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            Categoría
                        </label>

                        <input
                            type="text"
                            name="categoria"
                            class="form-control">

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            Departamento ID
                        </label>

                        <input
                            type="number"
                            name="departamento_id"
                            class="form-control">

                    </div>


                    <div class="form-check">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="es_simple"
                            id="esSimple">

                        <label
                            class="form-check-label"
                            for="esSimple">

                            Pregunta simple

                        </label>

                    </div>

                    <input type="hidden" name="crear_pregunta" value="1">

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
                        class="btn btn-success">

                        Guardar Pregunta

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<script>

document.getElementById("formNuevaPregunta").addEventListener("submit", async function(e){

    e.preventDefault();

    const form = e.target;
    const alertBox = document.getElementById("questionAlert");

    const formData = new FormData(form);

    const response = await fetch(window.location.href,{
        method: "POST",
        body: formData
    });

    const result = await response.json();

    if(result.success){

        alertBox.innerHTML =
            `<div class="alert alert-success">Pregunta creada correctamente</div>`;

        form.reset();

        setTimeout(()=>{

            const modal = bootstrap.Modal.getInstance(
                document.getElementById("modalNuevaPregunta")
            );

            modal.hide();

            location.reload(); // opcional

        },1000);

    }else{

        alertBox.innerHTML =
            `<div class="alert alert-danger">Error: ${result.error}</div>`;

    }

});

</script>

<?php
}