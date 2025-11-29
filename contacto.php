<?php require_once 'db.php'; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Contacto - Librería</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <div class="container my-4">
    <h1>Contacto</h1>
    <p>Complete el formulario y se guardará en la base de datos.</p>
    <?php if (isset($_GET['ok'])): ?>
      <div class="alert alert-success">Mensaje enviado. Gracias.</div>
    <?php endif; ?>
    <form action="contacto_guardar.php" method="post" id="contactForm">
      <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" name="nombre" id="nombre" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="correo" class="form-label">Correo</label>
        <input type="email" name="correo" id="correo" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="asunto" class="form-label">Asunto</label>
        <input type="text" name="asunto" id="asunto" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="comentario" class="form-label">Comentario</label>
        <textarea name="comentario" id="comentario" class="form-control" rows="5" required></textarea>
      </div>
      <button class="btn btn-primary" type="submit">Enviar</button>
    </form>
  </div>
  <script src="js/script.js"></script>
</body>
</html>
