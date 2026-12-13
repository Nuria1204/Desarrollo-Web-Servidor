<?php
if (esAdmin() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    $fecha = $_POST['fecha'] ?? date('Y-m-d');
    $imagen = '';
    if (!empty($_FILES['imagen']['name'])) {
        $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
            $nombre = 'noticia_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], 'img/' . $nombre)) $imagen = 'img/' . $nombre;
        }
    }
    $conexion->prepare("INSERT INTO noticia (Titulo,Contenido,Imagen,`Fecha publicación`) VALUES (?,?,?,?)")->execute([$titulo,$contenido,$imagen,$fecha]);
    header('Location: index.php?pagina=noticias'); exit;
}
if (isset($_GET['ver'])) {
    $q=$conexion->prepare("SELECT * FROM noticia WHERE Id=?"); $q->execute([(int)$_GET['ver']]); $noticia=$q->fetch(PDO::FETCH_ASSOC);
    ?>
    <main class="contenedor"><section>
    <?php if ($noticia): ?><h2><?= h($noticia['Titulo']) ?></h2><p><?= h($noticia['Fecha publicación']) ?></p>
    <?php if ($noticia['Imagen']): ?><img class="imagen-noticia" src="<?= h($noticia['Imagen']) ?>" alt="Imagen de noticia"><?php endif; ?>
    <p><?= nl2br(h($noticia['Contenido'])) ?></p>
    <?php else: ?><h2>Noticia no encontrada</h2><?php endif; ?>
    <a href="index.php?pagina=noticias">Volver a noticias</a></section></main>
    <?php
} else {
    $porPagina=4; $paginaActual=max(1,(int)($_GET['num']??1));
    $total=(int)$conexion->query("SELECT COUNT(*) FROM noticia")->fetchColumn();
    $totalPaginas=max(1,(int)ceil($total/$porPagina)); if($paginaActual>$totalPaginas)$paginaActual=$totalPaginas;
    $q=$conexion->prepare("SELECT * FROM noticia ORDER BY `Fecha publicación` DESC, Id DESC LIMIT ? OFFSET ?");
    $q->bindValue(1,$porPagina,PDO::PARAM_INT); $q->bindValue(2,($paginaActual-1)*$porPagina,PDO::PARAM_INT); $q->execute();
    $noticias=$q->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <main class="contenedor"><section><h2>Noticias</h2>
    <?php if (esAdmin()): ?><h3>Publicar noticia</h3><form method="POST" enctype="multipart/form-data">
    <label>Título:</label><input name="titulo" required><label>Contenido:</label><textarea name="contenido" rows="5" required></textarea>
    <label>Imagen:</label><input type="file" name="imagen" accept="image/*"><label>Fecha:</label><input type="date" name="fecha" value="<?= date('Y-m-d') ?>" required><button>Publicar</button></form><?php endif; ?>
    <?php foreach($noticias as $n): ?><article class="socio"><div>
    <?php if($n['Imagen']): ?><img class="imagen-noticia" src="<?= h($n['Imagen']) ?>" alt="Imagen noticia"><?php endif; ?>
    <h3><?= h($n['Titulo']) ?></h3><p><?= h(mb_substr($n['Contenido'],0,150)) ?>...</p><p>Fecha: <?= h($n['Fecha publicación']) ?></p>
    <a href="index.php?pagina=noticias&ver=<?= $n['Id'] ?>">Leer noticia completa</a></div></article><?php endforeach; ?>
    <div class="paginacion"><?php if($paginaActual>1): ?><a href="index.php?pagina=noticias&num=<?= $paginaActual-1 ?>">Anterior</a><?php endif; ?>
    <span>Página <?= $paginaActual ?> de <?= $totalPaginas ?></span>
    <?php if($paginaActual<$totalPaginas): ?><a href="index.php?pagina=noticias&num=<?= $paginaActual+1 ?>">Siguiente</a><?php endif; ?></div>
    </section></main>
    <?php
}
