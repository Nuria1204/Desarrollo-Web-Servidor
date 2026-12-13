<?php
require_once "conexion.php";
require_once "utilidades.php";

$mensaje = "";
$error = "";

if (usuario_actual() && $_SESSION["tipo"] == "admin") {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["borrar_id"])) {
        $id_borrar = (int)$_POST["borrar_id"];
        if ($id_borrar != $_SESSION["id"]) {
            $borrar = $conexion->prepare("DELETE FROM usuarios WHERE id = ? AND tipo <> 'admin'");
            $borrar->bind_param("i", $id_borrar);
            $borrar->execute();
            $mensaje = "Usuario eliminado correctamente.";
        } else {
            $error = "No puedes borrar tu propio usuario.";
        }
    }
    $lista = $conexion->query("SELECT id, login, nombre_completo, tipo FROM usuarios ORDER BY id");
} elseif (usuario_actual()) {
    // Usuario normal o socio: puede modificar sus datos, pero no el tipo.
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = trim($_POST["nombre_completo"] ?? "");
        $nuevo_login = trim($_POST["login"] ?? "");
        $nueva_clave = $_POST["password"] ?? "";
        if ($nombre == "" || $nuevo_login == "") {
            $error = "El login y el nombre completo son obligatorios.";
        } else {
            $comprobar = $conexion->prepare("SELECT id FROM usuarios WHERE login = ? AND id <> ?");
            $comprobar->bind_param("si", $nuevo_login, $_SESSION["id"]);
            $comprobar->execute();
            if ($comprobar->get_result()->num_rows > 0) {
                $error = "Ese login ya está utilizado por otro usuario.";
            } else {
                if ($nueva_clave != "") {
                    $hash = password_hash($nueva_clave, PASSWORD_DEFAULT);
                    $actualizar = $conexion->prepare("UPDATE usuarios SET login = ?, nombre_completo = ?, password = ? WHERE id = ?");
                    $actualizar->bind_param("sssi", $nuevo_login, $nombre, $hash, $_SESSION["id"]);
                } else {
                    $actualizar = $conexion->prepare("UPDATE usuarios SET login = ?, nombre_completo = ? WHERE id = ?");
                    $actualizar->bind_param("ssi", $nuevo_login, $nombre, $_SESSION["id"]);
                }
                if ($actualizar->execute()) {
                    $_SESSION["login"] = $nuevo_login;
                    $_SESSION["nombre"] = $nombre;
                    $mensaje = "Tus datos se han actualizado.";
                } else {
                    $error = "No se han podido actualizar los datos.";
                }
            }
        }
    }
    $consulta = $conexion->prepare("SELECT login, nombre_completo, tipo FROM usuarios WHERE id = ?");
    $consulta->bind_param("i", $_SESSION["id"]);
    $consulta->execute();
    $mis_datos = $consulta->get_result()->fetch_assoc();
} else {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $login = trim($_POST["login"] ?? "");
        $nombre = trim($_POST["nombre_completo"] ?? "");
        $clave = $_POST["password"] ?? "";
        if ($login == "" || $nombre == "" || $clave == "") {
            $error = "Todos los campos son obligatorios.";
        } else {
            $comprobar = $conexion->prepare("SELECT id FROM usuarios WHERE login = ?");
            $comprobar->bind_param("s", $login);
            $comprobar->execute();
            if ($comprobar->get_result()->num_rows > 0) {
                $error = "Ese login ya existe. Elige otro.";
            } else {
                $hash = password_hash($clave, PASSWORD_DEFAULT);
                $tipo = "normal";
                $insertar = $conexion->prepare("INSERT INTO usuarios (login, nombre_completo, password, tipo) VALUES (?, ?, ?, ?)");
                $insertar->bind_param("ssss", $login, $nombre, $hash, $tipo);
                if ($insertar->execute()) {
                    $mensaje = "Registro realizado. Ya puedes iniciar sesión.";
                } else {
                    $error = "No se ha podido realizar el registro.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<?php require "header.php"; ?>
<main>
    <h2>Usuarios</h2>
    <?php if ($mensaje != "") echo "<p style='color:green;'>" . htmlspecialchars($mensaje) . "</p>"; ?>
    <?php if ($error != "") echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>"; ?>

    <?php if (usuario_actual() && $_SESSION["tipo"] == "admin") { ?>
        <h3>Listado de usuarios</h3>
        <table border="1" cellpadding="8">
            <tr><th>ID</th><th>Login</th><th>Nombre completo</th><th>Tipo</th><th>Acción</th></tr>
            <?php while ($fila = $lista->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $fila["id"]; ?></td>
                    <td><?php echo htmlspecialchars($fila["login"]); ?></td>
                    <td><?php echo htmlspecialchars($fila["nombre_completo"]); ?></td>
                    <td><?php echo htmlspecialchars($fila["tipo"]); ?></td>
                    <td>
                        <?php if ($fila["tipo"] != "admin") { ?>
                        <form method="POST" onsubmit="return confirm('¿Seguro que quieres borrar este usuario?');">
                            <input type="hidden" name="borrar_id" value="<?php echo $fila['id']; ?>">
                            <button type="submit">Borrar</button>
                        </form>
                        <?php } else { echo "Administrador"; } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    <?php } elseif (usuario_actual()) { ?>
        <h3>Modificar mis datos</h3>
        <form method="POST">
            <label>Login:</label><br>
            <input type="text" name="login" required value="<?php echo htmlspecialchars($mis_datos['login']); ?>"><br><br>
            <label>Nombre completo:</label><br>
            <input type="text" name="nombre_completo" required value="<?php echo htmlspecialchars($mis_datos['nombre_completo']); ?>"><br><br>
            <label>Nueva contraseña (dejar vacía si no quieres cambiarla):</label><br>
            <input type="password" name="password"><br><br>
            <label>Tipo de usuario:</label><br>
            <input type="text" value="<?php echo htmlspecialchars($mis_datos['tipo']); ?>" disabled><br><br>
            <button type="submit">Guardar cambios</button>
        </form>
    <?php } else { ?>
        <h3>Registro de usuario</h3>
        <form method="POST">
            <label>Login:</label><br>
            <input type="text" name="login" required><br><br>
            <label>Nombre completo:</label><br>
            <input type="text" name="nombre_completo" required><br><br>
            <label>Contraseña:</label><br>
            <input type="password" name="password" required><br><br>
            <button type="submit">Registrarme</button>
        </form>
    <?php } ?>
</main>
<footer><?php require "footer.php"; ?></footer>
</body>
</html>
