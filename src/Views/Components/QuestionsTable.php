<?php

declare(strict_types=1);

function renderQuestionsTable(array $questions): void
{
    // Si viene la respuesta completa del cliente
    if (isset($questions['body'])) {
        $questions = $questions['body'];
    }
?>

<div class="table-gm-container shadow-none border-0">

    <table class="table table-striped table-bordered align-middle">

        <thead class="colors-gm-primary text-white">
            <tr>
                <th>#</th>
                <th>Pregunta</th>
                <th>Categoría</th>
                <th>Departamento</th>
                <th>Tipo</th>
                <th>Creado</th>
            </tr>
        </thead>

        <tbody>

        <?php if (empty($questions)): ?>

            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    No hay preguntas registradas
                </td>
            </tr>

        <?php else: ?>

            <?php foreach ($questions as $index => $q):

                $titulo = htmlspecialchars($q['titulo'] ?? '', ENT_QUOTES, 'UTF-8');
                $categoria = htmlspecialchars($q['categoria'] ?? '', ENT_QUOTES, 'UTF-8');
                $departamento = htmlspecialchars($q['departamento_id'] ?? '-', ENT_QUOTES, 'UTF-8');

                $fecha = '';
                if (!empty($q['created_at'])) {
                    $fecha = date("d/m/Y H:i", strtotime($q['created_at']));
                }

                $tipo = !empty($q['es_simple'])
                    ? "<span class='badge bg-success'>Simple</span>"
                    : "<span class='badge bg-secondary'>Compleja</span>";
            ?>

            <tr>

                <td><?= $index + 1 ?></td>

                <td>
                    <strong><?= $titulo ?></strong>
                </td>

                <td>
                    <?= $categoria ?: '<span class="text-muted">—</span>' ?>
                </td>

                <td>
                    <?= $departamento ?>
                </td>

                <td>
                    <?= $tipo ?>
                </td>

                <td class="text-muted">
                    <?= $fecha ?>
                </td>

            </tr>

            <?php endforeach; ?>

        <?php endif; ?>

        </tbody>

    </table>

</div>

<?php
}