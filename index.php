<?php
$host="localhost";$user="root";$password="";$db="noticias_lola";
$conn=new mysqli($host,$user,$password,$db);
$result = $conn->query("SELECT * FROM noticias ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Lola Noticias</title>
  <link rel="stylesheet" href="styles.css" />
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
  <section class="left-panel">
    <h1>Noticias Lola</h1>
    <p>Todo lo que debes saber sobre tu comunidad estudiantil 👨🏻‍🎓</p>
  </section>

  <section class="news-grid">
    <?php while($row=$result->fetch_assoc()): ?>
    <article class="card categoria-<?php echo $row['category']; ?>">
      <?php if(!empty($row['imagen'])): ?>
        <img src="uploads/<?php echo $row['imagen']; ?>" style="width:100%;border-radius:8px;">
      <?php endif; ?>
      <span><?php echo ucfirst($row['category']); ?></span>
      <h2><?php echo $row['title']; ?></h2>
      <p><?php echo substr($row['content'],0,120).'...'; ?></p>
      <a href="noticia.php?id=<?php echo $row['id']; ?>" class="leer-mas">Leer más</a>
    </article>
    <?php endwhile; ?>
  </section>
</main>
</body>
</html>
