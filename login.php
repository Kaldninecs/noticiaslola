<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="stylesig.css">
</head>
<body>
<div class="login-container">
    <img src="assets/logo.jpeg" alt="Logo" class="logo">
    <h2>Iniciar Sesión</h2>
    <form method="POST" action="">
        <label>Usuario:</label>
        <input type="text" name="username" required>
        <label>Contraseña:</label>
        <input type="password" name="password" required>
        <button type="submit" name="login">Ingresar</button>
         <a href="index.php">Inicio</a>
    </form>
</div>

<?php
if(isset($_POST['login'])){
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "noticias_lola";
    $conn = new mysqli($host,$user,$password,$db);

    $usuario = $_POST['username'];
    $clave   = $_POST['password'];

    // Búsqueda en la tabla de usuarios
    $query  = $conn->query("SELECT * FROM usuarios WHERE usuario='$usuario' AND clave='$clave'");

    if($query && $query->num_rows == 1){
        // LOGIN CORRECTO
        header("Location: admin.php");
        exit;
    } else {
        echo '<script>alert("Usuario o contraseña incorrectos");</script>';
    }
}
?>
</body>
</html>
