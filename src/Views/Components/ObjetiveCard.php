<?php

function renderObjetiveCard(array $data): void
{
    $titulo = htmlspecialchars($data['titulo'] ?? '', ENT_QUOTES, 'UTF-8');
    $descripcion = htmlspecialchars($data['descripcion'] ?? '', ENT_QUOTES, 'UTF-8');
    $categoria = htmlspecialchars($data['categoria'] ?? '', ENT_QUOTES, 'UTF-8');
    $fecha = htmlspecialchars($data['created_at'] ?? '', ENT_QUOTES, 'UTF-8');

    echo "
        <div class='card kpi-card border-0 shadow-sm h-100' style='max-width:400px'>
            <div class='card-body'>
                <h5 class='card-title'>{$titulo}</h5>
                <p class='card-text'>{$descripcion}</p>

                <div style='font-size:12px;color:#666'>
                    <strong>Categoría:</strong> {$categoria}
                </div>

                <div style='font-size:12px;color:#999;margin-top:6px'>
                    {$fecha}
                </div>
            </div>
        </div>
    ";
}