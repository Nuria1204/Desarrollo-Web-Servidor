<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function usuario_actual() {
    return isset($_SESSION["id"]);
}

function comprobar_acceso() {
    $pagina = basename($_SERVER["PHP_SELF"]);

    if (!usuario_actual() && $pagina != "index.php" && $pagina != "usuarios.php") {
        header("Location: index.php");
        exit;
    }

    if ($pagina == "servicios.php" && usuario_actual() && $_SESSION["tipo"] == "normal") {
        header("Location: index.php?error=servicios");
        exit;
    }

    if ($pagina == "usuarios.php" && usuario_actual() && $_SESSION["tipo"] == "admin") {
        return;
    }
}

function formulario_para_iniciar_sesion($pagina_actual) {
    $pagina_actual = htmlspecialchars($pagina_actual, ENT_QUOTES, "UTF-8");
    return "<div class='login-container'>
        <form class='login-form' action='iniciar_sesion.php' method='POST'>
            <label for='username'>Usuario:</label>
            <input type='text' id='username' name='username' required>
            <label for='password'>Contraseña:</label>
            <input type='password' id='password' name='password' required>
            <input type='hidden' name='origen' value='$pagina_actual'>
            <button type='submit'>Iniciar sesión</button>
        </form>
    </div>";
}

function formulario_sesion_iniciada($nombre_usuario) {
    $nombre_usuario = htmlspecialchars($nombre_usuario, ENT_QUOTES, "UTF-8");
    return "<div class='login-container'>
        <div class='login-form'>
            <p>Usuario: <strong>$nombre_usuario</strong></p>
            <a href='usuarios.php'>Mi cuenta / Usuarios</a>
            <form action='cerrar_sesion.php' method='POST'><button type='submit'>Cerrar sesión</button></form>
        </div>
    </div>";
}

function menu_navegacion() {
    $menu = "<nav><ul>
        <li><a href='index.php'>Inicio</a></li>
        <li><a href='nosotros.php'>Nosotros</a></li>";
    if (!usuario_actual() || $_SESSION["tipo"] != "normal") {
        $menu .= "<li><a href='servicios.php'>Servicios</a></li>";
    }
    $menu .= "<li><a href='contacto.php'>Contacto</a></li>
        <li><a href='usuarios.php'>Usuarios</a></li>
        </ul></nav>";
    return $menu;
}
?>
