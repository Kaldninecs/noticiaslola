<?php
// --- CONEXIÓN ---
$host = "localhost";
$user = "root";
$password = "";
$db = "noticias_lola";
$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// --- GUARDAR NUEVA NOTICIA ---
if (isset($_POST['title'])) {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];

    // imagen
    $imgName = "";
    if (!empty($_FILES['imagen']['name'])) {
        $imgName = basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], "uploads/" . $imgName);
    }

    // video
    $videoName = "";
    if (!empty($_FILES['video']['name'])) {
        $videoName = basename($_FILES['video']['name']);
        move_uploaded_file($_FILES['video']['tmp_name'], "uploads/" . $videoName);
    }

    // guardar
    $conn->query("INSERT INTO noticias (title, category, content, imagen, video) 
                  VALUES ('$title', '$category', '$content', '$imgName', '$videoName')");
}

// --- ELIMINAR ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM noticias WHERE id=$id");
}

// --- LISTADO ---
$result = $conn->query("SELECT * FROM noticias ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin Noticias PHP</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<header class="header">
    <div class="logo">🛠️ Panel Administrador</div>
    <nav class="nav">
        <a href="index.php">Ver Sitio</a>
        <a href="mensajes.php">Mensajes</a>
    </nav>
</header>

<main class="main">
    <section class="form-section">
        <h2>Crear Nueva Noticia</h2>
        <form method="POST" action="admin.php" enctype="multipart/form-data">
            <label>Título: <input type="text" name="title" required></label>
            <label>Categoría:
                <select name="category">
                    <option value="deportes">Deportes</option>
                    <option value="estudiantes">Estudiantes</option>
                    <option value="eventos">Eventos</option>
                </select>
            </label>
            <label>Imagen:<input type="file" name="imagen"></label>
            <label>Video:<input type="file" name="video" accept="video/mp4,video/webm"></label>
            <label>Contenido:<textarea name="content" rows="5" required></textarea></label>
            <button type="submit">Publicar</button>
        </form>
    </section>

    <section class="list-section">
        <h2>Noticias Publicadas</h2>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="news-item">
                <h3><?php echo $row['title']; ?></h3>
                <p><strong>Categoría:</strong> <?php echo $row['category']; ?></p>
                <p><?php echo $row['content']; ?></p>

                <?php if (!empty($row['imagen'])): ?>
                    <img src="uploads/<?php echo $row['imagen']; ?>" width="140">
                <?php endif; ?>

                <?php if (!empty($row['video'])): ?>
                    <video width="200" controls style="margin-top: 10px;">
                        <source src="uploads/<?php echo $row['video']; ?>" type="video/mp4">
                        Tu navegador no soporta video.
                    </video>
                <?php endif; ?>

                <div class="actions" style="margin-top:10px;">
                    <a href="edit.php?id=<?php echo $row['id']; ?>">Editar</a>
                    <a href="admin.php?delete=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('¿Eliminar esta noticia?')">Eliminar</a>
                </div>
            </div>
        <?php endwhile; ?>
    </section>
</main>
</body>
</html>
