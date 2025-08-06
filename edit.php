<?php
$host="localhost";$user="root";$password="";$db="noticias_lola";
$conn=new mysqli($host,$user,$password,$db);

// cargar noticia actual
if(isset($_GET['id'])){
  $id = intval($_GET['id']);
  $res = $conn->query("SELECT * FROM noticias WHERE id=$id");
  $news = $res->fetch_assoc();
}

// guardar cambios
if(isset($_POST['id'])){
  $id       = intval($_POST['id']);
  $title    = $_POST['title'];
  $category = $_POST['category'];
  $content  = $_POST['content'];

  // Si viene una nueva imagen
  if(!empty($_FILES['imagen']['name'])){
    $imgName = basename($_FILES['imagen']['name']);
    move_uploaded_file($_FILES['imagen']['tmp_name'], "uploads/".$imgName);
    $conn->query("UPDATE noticias SET imagen='$imgName' WHERE id=$id");
  }

  // Si viene un nuevo video
  if(!empty($_FILES['video']['name'])){
    $videoName = basename($_FILES['video']['name']);
    move_uploaded_file($_FILES['video']['tmp_name'], "uploads/".$videoName);
    $conn->query("UPDATE noticias SET video='$videoName' WHERE id=$id");
  }

  // Actualizar datos principales
  $conn->query("UPDATE noticias SET title='$title', category='$category', content='$content' WHERE id=$id");

  header("Location: admin.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Noticia</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>

<header class="header">
  <div class="logo">✏️ Editar Noticia</div>
  <nav class="nav">
    <a href="admin.php">Volver al panel</a>
  </nav>
</header>

<main class="main">
<section class="form-section">
  <h2>Modificar noticia</h2>
  <form method="POST" action="edit.php" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $news['id']; ?>">

    <label>Título:
      <input type="text" name="title" value="<?php echo $news['title']; ?>" required>
    </label>

    <label>Categoría:
      <select name="category">
        <option value="deportes"    <?php if($news['category']=='deportes') echo 'selected';?>>Deportes</option>
        <option value="estudiantes"<?php if($news['category']=='estudiantes') echo 'selected';?>>Estudiantes</option>
        <option value="eventos"     <?php if($news['category']=='eventos') echo 'selected';?>>Eventos</option>
      </select>
    </label>

    <label>Imagen actual:<br>
      <?php if(!empty($news['imagen'])): ?>
        <img src="uploads/<?php echo $news['imagen']; ?>" width="140"><br>
      <?php else: ?>
        (Sin imagen)
      <?php endif; ?>
    </label>

    <label>Reemplazar imagen:
      <input type="file" name="imagen">
    </label>

    <label>Video actual:<br>
      <?php if(!empty($news['video'])): ?>
        <video width="200" controls>
          <source src="uploads/<?php echo $news['video']; ?>" type="video/mp4">
        </video><br>
      <?php else: ?>
        (Sin video)
      <?php endif; ?>
    </label>

    <label>Reemplazar video:
      <input type="file" name="video" accept="video/mp4,video/webm">
    </label>

    <label>Contenido:
      <textarea name="content" rows="6" required><?php echo $news['content']; ?></textarea>
    </label>

    <button type="submit">Guardar Cambios</button>
  </form>
</section>
</main>
</body>
</html>
