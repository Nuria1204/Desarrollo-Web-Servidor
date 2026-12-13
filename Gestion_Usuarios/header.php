<?php
require_once "utilidades.php";
comprobar_acceso();
require_once "conexion.php";
$pagina_actual = basename($_SERVER['PHP_SELF']);
?>
<header>
    <div class="header-content">
        <h1>Bienvenido a Mi Página Web</h1>
        <?php
        if (usuario_actual()) {
            echo formulario_sesion_iniciada($_SESSION["nombre"]);
        } else {
            echo formulario_para_iniciar_sesion($pagina_actual);
        }
        ?>
    </div>
</header>
<?php echo menu_navegacion(); ?>
