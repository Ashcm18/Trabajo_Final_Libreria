Proyecto Final - Librería (PHP + MySQL + PDO)
Archivos incluidos:
- index.php             -> Listado de libros
- detalle_libro.php     -> Detalle de un libro y sus autores
- autores.php           -> Listado de autores
- detalle_autor.php     -> Detalle de un autor
- contacto.php          -> Formulario de contacto (usa POST)
- contacto_guardar.php  -> Guarda el contacto en la tabla 'contacto' (crea la tabla si no existe)
- db.php                -> Configuración de conexión PDO (editar credenciales)
- css/styles.css
- js/script.js
- Base Datos Libreria.sql (archivo SQL original proporcionado)
- README.txt (este archivo)

Instrucciones rápidas:
1) Importar el SQL proporcionado 'Base Datos Libreria.sql' en su servidor MySQL (por ejemplo usando phpMyAdmin o mysql CLI).
   Nombre de la BD que contiene los scripts: dblibreria (las tablas esperan ese nombre).
2) Editar db.php y configurar $DB_HOST, $DB_NAME, $DB_USER y $DB_PASS según su servidor.
3) Subir todos los archivos al servidor (directorio público). Asegúrese que el servidor soporte PHP y tenga PDO habilitado.
4) Acceder a index.php para ver el listado de libros. Contacto guardará datos en la tabla 'contacto' (se crea automáticamente).
5) Para revisión de código: todo usa PDO y sentencias preparadas cuando aplica.

Nota: El SQL original ya está incluido en este ZIP como 'Base Datos Libreria.sql'. Si desea que cree la tabla 'contacto' en ese SQL, puede ejecutar:
---- SQL para agregar tabla contacto ----
CREATE TABLE contacto (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fecha DATETIME NOT NULL,
  correo VARCHAR(255) NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  asunto VARCHAR(255) NOT NULL,
  comentario TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
---- FIN ----

¡Listo! Adaptalo a tu hosting y dime si quieres que lo suba a un hosting gratuito y prepare el enlace público.
