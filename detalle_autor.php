<?php
require_once 'db.php';
$id = $_GET['id'] ?? '';
if (!$id) {
    header('Location: autores.php');
    exit;
}
$stmt = $pdo->prepare('SELECT * FROM autores WHERE id_autor = ?');
$stmt->execute([$id]);
$autor = $stmt->fetch();
if (!$autor) {
    echo "Autor no encontrado.";
    exit;
}
// biografia si existe
$stmt2 = $pdo->prepare('SELECT biografia FROM biografias WHERE id_autor = ?');
$stmt2->execute([$id]);
$bio = $stmt2->fetchColumn();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Autor - <?= htmlspecialchars($autor['nombre'] . ' ' . $autor['apellido']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/styles.css">
</head>
<body class="p-3">
  <a href="autores.php">&larr; Volver</a>
  <h1><?= htmlspecialchars($autor['nombre']) ?> <?= htmlspecialchars($autor['apellido']) ?></h1>
  <p><strong>Teléfono:</strong> <?= htmlspecialchars($autor['telefono'] ?? '') ?></p>
  <p><strong>Dirección:</strong> <?= htmlspecialchars($autor['direccion'] ?? '') ?>, <?= htmlspecialchars($autor['ciudad'] ?? '') ?></p>
  <h3>Biografía</h3>
  <p><?= $bio ? nl2br(htmlspecialchars($bio)) : 'Biografía no disponible.' ?></p>
</body>
</html>
