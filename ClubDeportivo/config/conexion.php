<?php

$servidor = "localhost";
$puerto = "3307";
$usuario = "root";
$password = "";
$basedatos = "club_deportivo";

try {

    $conexion = new PDO(
        "mysql:host=$servidor;port=$puerto;dbname=$basedatos;charset=utf8mb4",
        $usuario,
        $password
    );

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die("Error de conexión: " . $e->getMessage());

}
