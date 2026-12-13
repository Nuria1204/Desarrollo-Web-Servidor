<?php
ob_start();
require_once 'config/conexion.php';
require_once 'config/utilidades.php';

$pagina = $_GET['pagina'] ?? 'inicio';

$publicas = ['inicio', 'servicios', 'testimonios', 'acceder'];
$privadas = ['socios', 'citas', 'mis_datos', 'productos', 'noticias', 'cerrar_sesion'];

if (!in_array($pagina, array_merge($publicas, $privadas))) {
    $pagina = 'inicio';
}

if (in_array($pagina, $privadas) && !usuarioConectado()) {
    header('Location: index.php?pagina=acceder');
    exit;
}
if ($pagina === 'socios' && !esAdmin()) {
    header('Location: index.php?pagina=inicio');
    exit;
}

require_once 'includes/cabecera.php';

$archivo = 'paginas/' . $pagina . '.php';
if (file_exists($archivo)) {
    require $archivo;
} else {
    echo '<main class="contenedor"><section><h2>Sección no disponible</h2></section></main>';
}

require_once 'includes/pie.php';
ob_end_flush();
