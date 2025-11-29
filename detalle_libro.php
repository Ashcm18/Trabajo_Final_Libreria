<?php
require_once 'db.php';
$id = $_GET['id'] ?? '';
if (!$id) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT * FROM titulos WHERE id_titulo = ?');
$stmt->execute([$id]);
$libro = $stmt->fetch();
if (!$libro) {
    echo "Libro no encontrado.";
    exit;
}
// obtener autores del libro
$stmt2 = $pdo->prepare('SELECT a.id_autor, a.nombre, a.apellido FROM autores a JOIN titulo_autor ta ON a.id_autor = ta.id_autor WHERE ta.id_titulo = ?');
$stmt2->execute([$id]);
$autores = $stmt2->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Detalle - <?= htmlspecialchars($libro['titulo']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/styles.css">
</head>
<body class="p-3">
  <a href="index.php">&larr; Volver</a>
  <h1><?= htmlspecialchars($libro['titulo']) ?></h1>
  <p><strong>Tipo:</strong> <?= htmlspecialchars($libro['tipo']) ?></p>
  <p><strong>Precio:</strong> <?= $libro['precio'] !== null ? '$' . number_format($libro['precio'],2) : 'N/A' ?></p>
  <p><strong>Sinopsis / Notas:</strong> <?= nl2br(htmlspecialchars($libro['notas'])) ?></p>
  <p><strong>Autores:</strong>
    <?php if ($autores): ?>
      <ul>
        <?php foreach ($autores as $a): ?>
          <li><?= htmlspecialchars($a['nombre']) ?> <?= htmlspecialchars($a['apellido']) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <span>Sin autores registrados</span>
    <?php endif; ?>
  </p>
</body>
</html>
