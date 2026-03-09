<?php

function renderObjetivosTable(array $data): void
{
    if (empty($data)) {
        echo '<div class="alert alert-info">No hay objetivos registrados.</div>';
        return;
    }
    echo '<div class="table-gm-container shadow-none border-0">';
    echo '<table class="table table-striped table-bordered align-middle">';
    echo '<thead class="colors-gm-primary text-white">';
    echo '<tr>';
    echo '<th>ID</th>';
    echo '<th>Título</th>';
    echo '<th>Descripción</th>';
    echo '<th>Categoría</th>';
    echo '<th>Creado</th>';
    echo '<th>Acciones</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    foreach ($data as $row) {

        $id = htmlspecialchars($row['id'] ?? '');
        $titulo = htmlspecialchars($row['titulo'] ?? '');
        $descripcion = htmlspecialchars($row['descripcion'] ?? '');
        $categoria = htmlspecialchars($row['categoria'] ?? '');
        $created = htmlspecialchars($row['created_at'] ?? '');

        echo '<tr>';
        echo "<td>{$id}</td>";
        echo "<td>{$titulo}</td>";
        echo "<td>{$descripcion}</td>";
        echo "<td>{$categoria}</td>";
        echo "<td>{$created}</td>";
        echo '<td>
                <a href="/objetivos/edit?id=' . $id . '" class="btn btn-sm btn-warning">Editar</a>
                <a href="/objetivos/delete?id=' . $id . '" class="btn btn-sm btn-danger" onclick="return confirm(\'¿Eliminar objetivo?\')">Eliminar</a>
              </td>';
        echo '</tr>';
    }

    echo '</tbody>';
    echo '</table>';
    echo '</div>';
}
