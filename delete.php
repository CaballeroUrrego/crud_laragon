<?php
include "config/database.php";

// Obtener el ID
$id = $_GET['id'];

// Eliminar registro
$sql = "DELETE FROM usuarios WHERE id = $id";
$conexion->query($sql);

// Volver a la lista
header("Location: index.php");
