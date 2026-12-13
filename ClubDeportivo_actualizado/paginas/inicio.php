<?php
$q=$conexion->query("SELECT * FROM noticia WHERE `Fecha publicación`<=CURDATE() ORDER BY `Fecha publicación` DESC,Id DESC LIMIT 3");
$noticias=$q->fetchAll(PDO::FETCH_ASSOC);
$q=$conexion->query("SELECT t.Contenido,s.Nombre FROM testimonio t JOIN socio s ON t.Autor=s.Id ORDER BY RAND() LIMIT 1");
$testimonio=$q->fetch(PDO::FETCH_ASSOC);
?>
<main class="contenedor">
<section class="bienvenida"><h2>Bienvenido a nuestro Club Deportivo</h2><p>Trabajamos para mejorar tu salud, tu bienestar y tu condición física.</p><p>Descubre nuestros servicios y disfruta del deporte con nosotros.</p></section>
<section><h2>Últimas noticias</h2>
<?php foreach($noticias as $n): ?><article class="socio"><?php if($n['Imagen']): ?><img class="imagen-noticia" src="<?= h($n['Imagen']) ?>" alt="Imagen de noticia"><?php endif; ?><div><h3><?= h($n['Titulo']) ?></h3><p><?= h(mb_substr(strip_tags($n['Contenido']),0,150)) ?>...</p><a href="index.php?pagina=noticias&ver=<?= $n['Id'] ?>">Leer noticia completa</a></div></article><?php endforeach; ?>
<?php if(!$noticias): ?><p>No hay noticias publicadas.</p><?php endif; ?></section>
<section><h2>Testimonio de nuestros socios</h2><?php if($testimonio): ?><blockquote><p>“<?= h($testimonio['Contenido']) ?>”</p><strong><?= h($testimonio['Nombre']) ?></strong></blockquote><?php else: ?><p>Aún no hay testimonios.</p><?php endif; ?></section>
<section><h2>Contacto</h2><p>Teléfono: 600 000 000</p><p>Email: contacto@clubdeportivo.com</p></section>
</main>
