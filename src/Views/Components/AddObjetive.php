<?php

require_once __DIR__ . '/../../config/SupabaseConfig.php';
require_once __DIR__ . '/../../services/SupabaseClient.php';

use App\Config\SupabaseConfig;
use App\Services\SupabaseClient;


/**
 * Maneja el guardado del objetivo
 */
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


          //  header("Location: /configuracion");
          //  exit;

        } catch (\Throwable $th) {

            echo "<div class='alert alert-danger'>Error: {$th->getMessage()}</div>";

        }
    }
}


/**
 * Renderiza botón + modal
 */
function renderAddObjetive(): void
{
?>

<button 
class="btn btn-gm-primary rounded-pill px-4 fw-bold shadow-sm"
data-bs-toggle="modal"
data-bs-target="#modalObjetivo">

<i class="fas fa-plus me-2"></i>
Nuevo Objetivo

</button>


<div class="modal fade" id="modalObjetivo" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header">

                <h5 class="modal-title">
                    Nuevo Objetivo
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>


            <!-- BODY -->
            <div class="modal-body">

                <form method="POST" id="objetivoForm">

                    <div class="row g-3">

                        <div class="col-12">

                            <div class="form-floating">

                                <input
                                    type="text"
                                    class="form-control"
                                    name="titulo"
                                    placeholder="Título"
                                    required>

                                <label>
                                    Título *
                                </label>

                            </div>

                        </div>


                        <div class="col-12">

                            <div class="form-floating">

                                <textarea
                                    class="form-control"
                                    name="descripcion"
                                    style="height:120px"></textarea>

                                <label>
                                    Descripción
                                </label>

                            </div>

                        </div>


                        <div class="col-12">

                            <div class="form-floating">

                                <input
                                    type="text"
                                    class="form-control"
                                    name="categoria">

                                <label>
                                    Categoría
                                </label>

                            </div>

                        </div>

                    </div>

                </form>

            </div>


            <!-- FOOTER -->
            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Cancelar

                </button>

                <button
                    type="submit"
                    form="objetivoForm"
                    name="crear_objetivo"
                    class="btn btn-success">

                    Guardar Objetivo

                </button>

            </div>

        </div>

    </div>

</div>

<?php
}