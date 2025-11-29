<?php
require_once 'db.php';
// Listado de libros
$stmt = $pdo->query('SELECT id_titulo, titulo, tipo, precio, fecha_pub FROM titulos ORDER BY titulo');
$libros = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Listado de Libros - Librería</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand" href="index.php">Librería</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Libros</a></li>
          <li class="nav-item"><a class="nav-link" href="autores.php">Autores</a></li>
          <li class="nav-item"><a class="nav-link" href="contacto.php">Contacto</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container my-4">
    <h1>Listado de Libros</h1>
    <p class="lead">Libros disponibles en la librería.</p>

    <?php if (count($libros) === 0): ?>
      <div class="alert alert-warning">No hay libros en la base de datos.</div>
    <?php else: ?>
      <div class="row">
        <?php foreach ($libros as $libro): ?>
          <div class="col-md-6">
            <div class="card mb-3">
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($libro['titulo']) ?></h5>
                <p class="card-text"><strong>Tipo:</strong> <?= htmlspecialchars($libro['tipo']) ?> </p>
                <p class="card-text"><strong>Precio:</strong> <?= $libro['precio'] !== null ? '$' . number_format($libro['precio'],2) : 'N/A' ?></p>
                <p class="card-text"><small class="text-muted">Publicado: <?= htmlspecialchars($libro['fecha_pub']) ?></small></p>
                <a href="detalle_libro.php?id=<?= urlencode($libro['id_titulo']) ?>" class="btn btn-sm btn-outline-primary">Ver detalle</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>

  <script src="js/script.js"></script>
</body>
</html>
