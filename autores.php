<?php
require_once 'db.php';
$stmt = $pdo->query('SELECT id_autor, nombre, apellido, ciudad, pais FROM autores ORDER BY apellido, nombre');
$autores = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Listado de Autores - Librería</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <div class="container my-4">
    <h1>Listado de Autores</h1>
    <p class="lead">Autores disponibles en la librería.</p>
    <?php if (count($autores) === 0): ?>
      <div class="alert alert-warning">No hay autores en la base de datos.</div>
    <?php else: ?>
      <table class="table table-striped">
        <thead><tr><th>Nombre</th><th>Ciudad</th><th>País</th><th>Ver</th></tr></thead>
        <tbody>
          <?php foreach ($autores as $a): ?>
            <tr>
              <td><?= htmlspecialchars($a['nombre']) ?> <?= htmlspecialchars($a['apellido']) ?></td>
              <td><?= htmlspecialchars($a['ciudad']) ?></td>
              <td><?= htmlspecialchars($a['pais']) ?></td>
              <td><a href="detalle_autor.php?id=<?= urlencode($a['id_autor']) ?>" class="btn btn-sm btn-outline-secondary">Detalle</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</body>
</html>
