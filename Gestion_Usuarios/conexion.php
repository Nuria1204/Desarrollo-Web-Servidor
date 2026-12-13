<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$basedatos = "sesiones";

$conexion = new mysqli($servidor, $usuario, $password, $basedatos);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");
?>
