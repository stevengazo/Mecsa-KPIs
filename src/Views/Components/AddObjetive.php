<?php

require_once __DIR__ . '/../../config/SupabaseConfig.php';
require_once __DIR__ . '/../../services/SupabaseClient.php';

use App\Config\SupabaseConfig;
use App\Services\SupabaseClient;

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

        // Redirige para evitar reenvío de POST
        header("Location: /configuracion");
        exit;

    } catch (\Throwable $th) {
        echo "<div style='color:red'>Error: {$th->getMessage()}</div>";
    }

}

?>

<button onclick="openModal()" class="btn btn-primary">
    Nuevo Objetivo
</button>

<div id="modalObjetivo" class="modal-overlay">

    <div class="modal-content">

        <h3>Nuevo Objetivo</h3>

        <form method="POST">

            <div class="form-group">
                <label>Título</label>
                <input type="text" name="titulo" required>
            </div>

            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion"></textarea>
            </div>

            <div class="form-group">
                <label>Categoría</label>
                <input type="text" name="categoria">
            </div>

            <div class="modal-actions">

                <button type="submit" name="crear_objetivo" class="btn btn-success">
                    Guardar
                </button>

                <button type="button" onclick="closeModal()" class="btn btn-secondary">
                    Cancelar
                </button>

            </div>

        </form>

    </div>

</div>

<style>

.modal-overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    display:none;
    align-items:center;
    justify-content:center;
}

.modal-content{
    background:white;
    padding:25px;
    border-radius:8px;
    width:400px;
}

.form-group{
    margin-bottom:12px;
}

input,textarea{
    width:100%;
    padding:6px;
}

.modal-actions{
    display:flex;
    justify-content:flex-end;
    gap:10px;
}

</style>

<script>

function openModal(){
    document.getElementById("modalObjetivo").style.display="flex"
}

function closeModal(){
    document.getElementById("modalObjetivo").style.display="none"
}

</script>