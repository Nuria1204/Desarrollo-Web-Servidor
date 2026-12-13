<?php
session_start();
require_once "conexion.php";

$login = trim($_POST["username"] ?? "");
$clave = $_POST["password"] ?? "";
$origen = basename($_POST["origen"] ?? "index.php");
$paginas_validas = ["index.php", "nosotros.php", "servicios.php", "contacto.php", "usuarios.php"];
if (!in_array($origen, $paginas_validas)) $origen = "index.php";

$consulta = $conexion->prepare("SELECT id, login, nombre_completo, password, tipo FROM usuarios WHERE login = ?");
$consulta->bind_param("s", $login);
$consulta->execute();
$resultado = $consulta->get_result();

if ($usuario = $resultado->fetch_assoc()) {
    if (password_verify($clave, $usuario["password"])) {
        $_SESSION["id"] = $usuario["id"];
        $_SESSION["login"] = $usuario["login"];
        $_SESSION["nombre"] = $usuario["nombre_completo"];
        $_SESSION["tipo"] = $usuario["tipo"];
        if ($_SESSION["tipo"] == "normal" && $origen == "servicios.php") $origen = "index.php";
        header("Location: " . $origen);
        exit;
    }
}
header("Location: index.php?error=login");
exit;
?>
