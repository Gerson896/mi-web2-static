<?php
// model/conexion.php
$host = "localhost";
$user = "root";
$pass = "";
$db = "web2";

$conexion = new mysqli($host, $user, $pass, $db);
if ($conexion->connect_errno) {
    die("Error de conexión: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");
?>
