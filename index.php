<?php
include "config/database.php";

// consulta para traer todos los usuarios
$sql = "SELECT * FROM usuarios";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>CRUD - Usuarios</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

  <h1>Lista de Usuarios</h1>

  <a href="create.php">➕ Nuevo Usuario</a>

  <table>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Email</th>
      <th>Acciones</th>
    </tr>

    <?php if ($resultado->num_rows > 0): ?>
      <?php while ($fila = $resultado->fetch_assoc()): ?>
        <tr>
          <td><?= $fila['id'] ?></td>
          <td><?= $fila['nombre'] ?></td>
          <td><?= $fila['email'] ?></td>
          <td>
            <a href="edit.php?id=<?= $fila['id'] ?>">✏️</a>
            <a href="delete.php?id=<?= $fila['id'] ?>" style="background:red;">🗑️</a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr>
        <td colspan="4">No hay registros</td>
      </tr>
    <?php endif; ?>

  </table>

</body>

</html>