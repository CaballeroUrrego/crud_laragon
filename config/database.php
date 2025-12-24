<?php
$host = "127.0.0.1";   // o localhost
$user = "root";
$pass = "";            // contraseña VACÍA
$db   = "crud_php";
$port = 3307;          // 🔥 CLAVE

$conexion = new mysqli($host, $user, $pass, $db, $port);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
