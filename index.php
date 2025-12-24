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

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <div class="container mt-5">

    <!-- TÍTULO Y BOTÓN -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="text-primary">
        <i class="fa-solid fa-users"></i> Lista de Usuarios
      </h2>

      <a href="create.php" class="btn btn-success">
        <i class="fa-solid fa-user-plus"></i> Nuevo Usuario
      </a>
    </div>

    <!-- TABLA -->
    <div class="card shadow">
      <div class="card-body">
        <table class="table table-bordered table-hover text-center align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Email</th>
              <th>Acciones</th>
            </tr>
          </thead>

          <tbody>
            <?php if ($resultado->num_rows > 0): ?>
              <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr>
                  <td><?= $fila['id'] ?></td>
                  <td><?= $fila['nombre'] ?></td>
                  <td><?= $fila['email'] ?></td>
                  <td>
                    <a href="edit.php?id=<?= $fila['id'] ?>" class="btn btn-warning btn-sm">
                      <i class="fa-solid fa-pen"></i>
                    </a>

                    <a href="delete.php?id=<?= $fila['id'] ?>" class="btn btn-danger btn-sm"
                      onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">
                      <i class="fa-solid fa-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="4">No hay registros</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>