<?php
// ===== conexión a la base de datos =====
$host = "localhost";
$user = "root";
$password = "";
$db = "noticias_lola";
$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
  die("Error de conexión: " . $conn->connect_error);
}

// ===== Si enviaron el formulario =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = $_POST['nombre'];
  $correo = $_POST['correo'];
  $mensaje = $_POST['mensaje'];

  // guardar el mensaje en la tabla "contacto"
  $conn->query("INSERT INTO contacto(nombre, correo, mensaje) VALUES('$nombre', '$correo', '$mensaje')");
  $enviado = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Contacto</title>
  <link rel="stylesheet" href="contacto.css" />
</head>
<body>

<header class="header">
  <div class="logo">📰 Noticias Lola</div>
  <nav class="nav">
      <a href="index.php">Inicio</a>
      <a href="deportes.php">Deportes</a>
      <a href="estudiantes.php">Estudiantes</a>
      <a href="eventos.php">Eventos</a>
      <a href="contacto.php">Contacto</a>
      <a href="login.php">Iniciar sesión</a>
  </nav>
</header>

<main class="main">
  <h1>Contacto</h1>

  <?php if(isset($enviado)): ?>
      <p class="ok">¡Mensaje enviado correctamente! ✅</p>
  <?php else: ?>
      <form method="POST" action="contacto.php" class="form-contacto">
        <label>Nombre:
          <input type="text" name="nombre" required>
        </label>

        <label>Correo:
          <input type="email" name="correo" required>
        </label>

        <label>Mensaje:
          <textarea name="mensaje" rows="5" required></textarea>
        </label>

        <button type="submit">Enviar</button>
      </form>
  <?php endif; ?>

</main>
</body>
</html>
