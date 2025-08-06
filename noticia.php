<?php
$host="localhost";$user="root";$password="";$db="noticias_lola";
$conn=new mysqli($host,$user,$password,$db);
$id = $_GET['id'];
$r = $conn->query("SELECT * FROM noticias WHERE id=$id");
$noticia = $r->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title><?php echo $noticia['title']; ?></title>
  <link rel="stylesheet" href="noticia.css">
  <style>
    .video-wrapper {
      display: flex;
      justify-content: center;
      margin: 30px 0;
    }
    .video-wrapper iframe {
      width: 80%;
      max-width: 800px;
      height: 400px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
  </style>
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
  <h1><?php echo $noticia['title']; ?></h1>
  
  <?php if(!empty($noticia['imagen'])): ?>
    <img src="uploads/<?php echo $noticia['imagen']; ?>" style="width:100%;border-radius:10px;margin-bottom:20px;">
  <?php endif; ?>
  
<?php if (!empty($noticia['video'])): ?>
  <div class="video-wrapper" style="display: flex; justify-content: center; margin: 30px 0;">
    <video width="80%" controls>
      <source src="uploads/<?php echo $noticia['video']; ?>" type="video/mp4">
      Tu navegador no puede reproducir este video.
    </video>
  </div>
<?php endif; ?>


  <span class="categoria"><?php echo $noticia['category']; ?></span>
  <p><?php echo $noticia['content']; ?></p>
  <a href="index.php" class="btn-back">← Volver</a>
</main>
</body>
</html>
