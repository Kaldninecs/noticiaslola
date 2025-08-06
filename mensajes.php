<?php
// mensajes.php - ver mensajes guardados desde contacto.php
$host = "localhost";
$user = "root";
$password = "";
$db = "noticias_lola";
$conn = new mysqli($host,$user,$password,$db);
if($conn->connect_error){die("Error: ".$conn->connect_error);}  

$mensajes = $conn->query("SELECT * FROM contacto ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mensajes recibidos</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>
<header class="header">
  <div class="logo">📬 Mensajes - Administrador</div>
  <nav class="nav">
    <a href="admin.php">Volver al panel</a>
  </nav>
</header>
<main class="main">
  <section class="list-section">
    <h2>Mensajes de Contacto</h2>
    <?php while($m = $mensajes->fetch_assoc()): ?>
      <div class="news-item">
        <p><strong>Nombre:</strong> <?php echo $m['nombre']; ?></p>
        <p><strong>Correo:</strong> <?php echo $m['correo']; ?></p>
        <p><strong>Mensaje:</strong> <?php echo $m['mensaje']; ?></p>
        <p><em><?php echo $m['fecha']; ?></em></p>
      </div>
    <?php endwhile; ?>
  </section>
</main>
</body>
</html>
