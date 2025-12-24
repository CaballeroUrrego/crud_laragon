<?php
include "config/database.php";

if ($_POST) {
  $nombre = $_POST['nombre'];
  $email = $_POST['email'];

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

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">

        <div class="card shadow">
          <div class="card-header bg-success text-white">
            <h4 class="mb-0">
              <i class="fa-solid fa-user-plus"></i> Nuevo Usuario
            </h4>
          </div>

          <div class="card-body">
            <form method="POST">

              <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Correo</label>
                <input type="email" name="email" class="form-control" placeholder="Correo" required>
              </div>

              <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                  <i class="fa-solid fa-save"></i> Guardar
                </button>

                <a href="index.php" class="btn btn-secondary">
                  <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
              </div>

            </form>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>