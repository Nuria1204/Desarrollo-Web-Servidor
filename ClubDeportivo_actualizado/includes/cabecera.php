<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Deportivo</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header>
    <h1>Club Deportivo</h1>
    <p>Deporte, salud y bienestar</p>
</header>
<nav>
    <a href="index.php?pagina=inicio">Inicio</a>
    <a href="index.php?pagina=servicios">Servicios</a>
    <a href="index.php?pagina=testimonios">Testimonios</a>
    <a href="index.php?pagina=noticias">Noticias</a>
    <?php if (esAdmin()): ?>
        <a href="index.php?pagina=socios">Socios</a>
        <a href="index.php?pagina=citas">Citas</a>
        <a href="index.php?pagina=productos">Productos</a>
        <a href="index.php?pagina=cerrar_sesion">Cerrar sesión de Administrador</a>
    <?php elseif (esSocio()): ?>
        <a href="index.php?pagina=mis_datos">Mis datos personales</a>
        <a href="index.php?pagina=citas">Mis citas</a>
        <a href="index.php?pagina=productos">Productos</a>
        <a href="index.php?pagina=cerrar_sesion">Cerrar sesión de <?= h($_SESSION['usuario']['nombre']) ?></a>
    <?php else: ?>
        <a href="index.php?pagina=acceder">Acceder</a>
    <?php endif; ?>
</nav>
