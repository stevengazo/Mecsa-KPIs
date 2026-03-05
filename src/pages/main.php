<?php

$id = $_GET['id'] ?? null;

?>

<h1>Main</h1>

<?php if ($id): ?>
    <p>ID recibido: <?= htmlspecialchars($id) ?></p>
<?php else: ?>
    <p>No se recibió ID</p>
<?php endif; ?>