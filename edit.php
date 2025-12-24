<?php
include "config/database.php";

// 1️⃣ Obtener el ID desde la URL
$id = $_GET['id'];

// 2️⃣ Traer los datos del usuario
$sql = "SELECT * FROM usuarios WHERE id = $id";
$resultado = $conexion->query($sql);
$usuario = $resultado->fetch_assoc();

// 3️⃣ Si el formulario se envía, actualizar
if ($_POST) {
    $nombre = $_POST['nombre'];
    $email  = $_POST['email'];

    $sql = "UPDATE usuarios SET nombre='$nombre', email='$email' WHERE id=$id";
    $conexion->query($sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<h1>Editar Usuario</h1>

<form method="POST">
    <input type="text" name="nombre" value="<?= $usuario['nombre'] ?>" required>
    <input type="email" name="email" value="<?= $usuario['email'] ?>" required>
    <button type="submit">Actualizar</button>
</form>

</body>
</html>
