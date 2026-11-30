<?php
ob_start();
require_once 'config/conexion.php';
$pagina = $_GET['pagina'] ?? 'inicio';

$paginasPermitidas = [
    'inicio',
    'socios',
    'servicios',
    'testimonios',
    'noticias',
    'citas'
];

if (!in_array($pagina, $paginasPermitidas)) {
    $pagina = 'inicio';
}

require_once 'includes/cabecera.php';

if ($pagina == 'inicio') {

    require 'paginas/inicio.php';

} elseif ($pagina == 'socios') {

    require 'paginas/socios.php';
    
}elseif ($pagina == 'servicios') {

    require 'paginas/servicios.php';

}elseif ($pagina == 'testimonios') {

    require 'paginas/testimonios.php';
 
}elseif ($pagina == 'noticias') {

    require 'paginas/noticias.php';
    
}elseif ($pagina == 'citas') {

    require 'paginas/citas.php';     


} else {

    echo '<main class="contenedor">';
    echo '<h2>Sección en construcción</h2>';
    echo '<p>Estamos preparando este apartado.</p>';
    echo '</main>';

}

require_once 'includes/pie.php';

?>
