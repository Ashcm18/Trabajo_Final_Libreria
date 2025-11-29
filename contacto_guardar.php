<?php
require_once 'db.php';
// crear tabla contacto si no existe
$pdo->exec("CREATE TABLE IF NOT EXISTS contacto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha DATETIME NOT NULL,
    correo VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    asunto VARCHAR(255) NOT NULL,
    comentario TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// obtener y validar datos
$nombre = $_POST['nombre'] ?? '';
$correo = $_POST['correo'] ?? '';
$asunto = $_POST['asunto'] ?? '';
$comentario = $_POST['comentario'] ?? '';

if (!$nombre || !$correo || !$asunto || !$comentario) {
    header('Location: contacto.php?ok=0');
    exit;
}

$stmt = $pdo->prepare('INSERT INTO contacto (fecha, correo, nombre, asunto, comentario) VALUES (NOW(), ?, ?, ?, ?)');
$stmt->execute([$correo, $nombre, $asunto, $comentario]);

header('Location: contacto.php?ok=1');
exit;
?>