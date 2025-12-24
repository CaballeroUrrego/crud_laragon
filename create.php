<?php
include "config/database.php";

if ($_POST) {
  $nombre = $_POST['nombre'];
  $email  = $_POST['email'];

  $sql = "INSERT INTO usuarios (nombre, email) VALUES ('$nombre', '$email')";
  $conexion->query($sql);

  header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Nuevo Usuario</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

  <h1>Nuevo Usuario</h1>

  <form method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="email" name="email" placeholder="Correo" required>
    <button type="submit">Guardar</button>
  </form>

</body>

</html>