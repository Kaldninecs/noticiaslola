<?php
// estudiantes.php - mostrar noticias de estudiantes destacados
$host = "localhost";
$user = "root";
$password = "";
$db = "noticias_lola";
$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) { die("Error de conexión: " . $conn->connect_error); }

$result = $conn->query("SELECT * FROM noticias WHERE category='estudiantes' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Estudiantes</title>
  <link rel="stylesheet" href="estilo_publico.css">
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
  <h1>Estudiantes Destacados</h1>
  <section class="news-grid">
    <?php while($row = $result->fetch_assoc()): ?>
      <article class="card categoria-estudiantes">
         <img src="uploads/<?php echo $row['imagen']; ?>" style="width:100%;border-radius:8px;">
        <span>Estudiantes</span>
        <h2><?php echo $row['title']; ?></h2>
        <p><?php echo substr($row['content'],0,100).'...'; ?></p>
        <a href="noticia.php?id=<?php echo $row['id']; ?>" style="display:inline-block; margin-top:10px; background:#f4d35e; padding:8px 12px; border-radius:5px; font-weight:bold; text-decoration:none; color:#002b5b;">Leer más</a>
      </article>
      <?php if (!empty($noticia['video'])): ?>
    <video controls width="100%">
        <source src="<?php echo $noticia['video']; ?>" type="video/mp4">
        Tu navegador no soporta el video.
    </video>
<?php endif; ?>
    <?php endwhile; ?>
  </section>
</main>
</body>
</html>
