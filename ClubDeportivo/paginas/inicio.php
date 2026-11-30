<?php

$sqlNoticias = "SELECT * FROM noticia
                WHERE `Fecha publicación` <= CURDATE()
                ORDER BY `Fecha publicación` DESC, Id DESC
                LIMIT 3";

$consultaNoticias = $conexion->prepare($sqlNoticias);
$consultaNoticias->execute();
$noticias = $consultaNoticias->fetchAll(PDO::FETCH_ASSOC);

$sqlTestimonio = "SELECT testimonio.Contenido, socio.Nombre
                  FROM testimonio
                  INNER JOIN socio ON testimonio.Autor = socio.Id
                  ORDER BY RAND()
                  LIMIT 1";

$consultaTestimonio = $conexion->prepare($sqlTestimonio);
$consultaTestimonio->execute();
$testimonio = $consultaTestimonio->fetch(PDO::FETCH_ASSOC);

?>

<main class="contenedor">

    <section class="bienvenida">
        <h2>Bienvenido a nuestro Club Deportivo</h2>

        <p>En nuestro club trabajamos para mejorar tu salud,
        tu bienestar y tu condición física.</p>

        <p>Descubre nuestros servicios y disfruta del deporte con nosotros.</p>
    </section>


    <section>
        <h2>Últimas noticias</h2>

        <?php if (count($noticias) > 0): ?>

            <?php foreach ($noticias as $noticia): ?>

                <article class="socio">

                    <?php if (!empty($noticia['Imagen'])): ?>
                        <img class="imagen-noticia"
                             src="<?php echo htmlspecialchars($noticia['Imagen']); ?>"
                             alt="Imagen de la noticia">
                    <?php endif; ?>

                    <div>
                        <h3>
                            <?php echo htmlspecialchars($noticia['Titulo']); ?>
                        </h3>

                        <p>
                            <?php
                            echo htmlspecialchars(
                                mb_substr(strip_tags($noticia['Contenido']), 0, 150)
                            );
                            ?>...
                        </p>

                        <a href="index.php?pagina=noticias&ver=<?php echo $noticia['Id']; ?>">
                            Leer noticia completa
                        </a>
                    </div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Todavía no hay noticias publicadas.</p>

        <?php endif; ?>

    </section>


    <section>
        <h2>Testimonio de nuestros socios</h2>

        <?php if ($testimonio): ?>

            <blockquote>
                <p>
                    "<?php echo htmlspecialchars($testimonio['Contenido']); ?>"
                </p>

                <p>
                    <strong>
                        <?php echo htmlspecialchars($testimonio['Nombre']); ?>
                    </strong>
                </p>
            </blockquote>

        <?php else: ?>

            <p>Todavía no hay testimonios disponibles.</p>

        <?php endif; ?>

    </section>


    <section>
        <h2>Contacto</h2>

        <p>¿Tienes alguna pregunta? Contacta con nosotros.</p>
        <p>Teléfono: 600 000 000</p>
        <p>Email: contacto@clubdeportivo.com</p>
    </section>

</main>
