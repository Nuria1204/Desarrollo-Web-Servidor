<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $fecha = $_POST['fecha'];

    $imagen = '';

    if (!empty($_FILES['imagen']['name'])) {

        $nombreImagen = time() . '_' . basename($_FILES['imagen']['name']);
        $ruta = 'img/' . $nombreImagen;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
            $imagen = $ruta;
        }
    }

    $sql = "INSERT INTO noticia (Titulo, Contenido, Imagen, `Fecha publicación`)
            VALUES (?, ?, ?, ?)";

    $consulta = $conexion->prepare($sql);
    $consulta->execute([
        $titulo,
        $contenido,
        $imagen,
        $fecha
    ]);

    header('Location: index.php?pagina=noticias');
    exit;
}

if (isset($_GET['ver'])) {

    $sql = "SELECT * FROM noticia WHERE Id = ?";

    $consulta = $conexion->prepare($sql);
    $consulta->execute([$_GET['ver']]);

    $noticia = $consulta->fetch(PDO::FETCH_ASSOC);

    ?>

    <main class="contenedor">

        <?php if ($noticia): ?>

            <section>

                <h2><?= htmlspecialchars($noticia['Titulo']) ?></h2>

                <p>
                    Fecha de publicación:
                    <?= htmlspecialchars($noticia['Fecha publicación']) ?>
                </p>

                <?php if (!empty($noticia['Imagen'])): ?>

                    <img
                        src="<?= htmlspecialchars($noticia['Imagen']) ?>"
                        alt="Imagen de la noticia"
                        class="imagen-noticia"
                    >

                <?php endif; ?>

                <p>
                    <?= nl2br(htmlspecialchars($noticia['Contenido'])) ?>
                </p>

            </section>

        <?php else: ?>

            <section>
                <h2>Noticia no encontrada</h2>
            </section>

        <?php endif; ?>

        <a href="index.php?pagina=noticias">Volver a noticias</a>

    </main>

    <?php

} else {

    $porPagina = 4;
    $paginaActual = isset($_GET['num']) ? max(1, (int) $_GET['num']) : 1;
    $inicio = ($paginaActual - 1) * $porPagina;
    $sql = "SELECT COUNT(*) FROM noticia";
    $consulta = $conexion->prepare($sql);
    $consulta->execute();
    $totalNoticias = $consulta->fetchColumn();
    $totalPaginas = ceil($totalNoticias / $porPagina);

    $sql = "SELECT * FROM noticia
            ORDER BY `Fecha publicación` DESC, Id DESC
            LIMIT ? OFFSET ?";

    $consulta = $conexion->prepare($sql);
    $consulta->bindValue(1, $porPagina, PDO::PARAM_INT);
    $consulta->bindValue(2, $inicio, PDO::PARAM_INT);
    $consulta->execute();

    $noticias = $consulta->fetchAll(PDO::FETCH_ASSOC);

    ?>

    <main class="contenedor">

        <h2>Gestión de noticias</h2>

        <section>

            <h3>Añadir nueva noticia</h3>

            <form method="POST" enctype="multipart/form-data">

                <label>Título:</label>

                <input
                    type="text"
                    name="titulo"
                    required
                >

                <label>Contenido:</label>

                <textarea
                    name="contenido"
                    rows="6"
                    required
                ></textarea>

                <label>Imagen:</label>

                <input
                    type="file"
                    name="imagen"
                    accept="image/*"
                >

                <label>Fecha de publicación:</label>

                <input
                    type="date"
                    name="fecha"
                    required
                >

                <button type="submit">Publicar noticia</button>

            </form>

        </section>

        <section>

            <h3>Todas las noticias</h3>

            <?php if (count($noticias) > 0): ?>

                <?php foreach ($noticias as $noticia): ?>

                    <div class="socio">

                        <div>

                            <?php if (!empty($noticia['Imagen'])): ?>

                                <img
                                    src="<?= htmlspecialchars($noticia['Imagen']) ?>"
                                    alt="Imagen de la noticia"
                                    class="imagen-noticia"
                                >

                            <?php endif; ?>

                            <h4>
                                <?= htmlspecialchars($noticia['Titulo']) ?>
                            </h4>

                            <p>
                                <?= htmlspecialchars(substr($noticia['Contenido'], 0, 150)) ?>...
                            </p>

                            <p>
                                Fecha:
                                <?= htmlspecialchars($noticia['Fecha publicación']) ?>
                            </p>

                            <a href="index.php?pagina=noticias&ver=<?= $noticia['Id'] ?>">
                                Leer noticia completa
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No hay noticias disponibles.</p>

            <?php endif; ?>

            <div class="paginacion">

                <?php if ($paginaActual > 1): ?>

                    <a href="index.php?pagina=noticias&num=<?= $paginaActual - 1 ?>">
                        Anterior
                    </a>

                <?php endif; ?>

                <span>
                    Página <?= $paginaActual ?> de <?= max(1, $totalPaginas) ?>
                </span>

                <?php if ($paginaActual < $totalPaginas): ?>

                    <a href="index.php?pagina=noticias&num=<?= $paginaActual + 1 ?>">
                        Siguiente
                    </a>

                <?php endif; ?>

            </div>

        </section>

    </main>

<?php } ?>
