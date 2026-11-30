<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $autor = $_POST['autor'];
    $contenido = $_POST['contenido'];
    $fecha = $_POST['fecha'];

    $sql = "INSERT INTO testimonio (Autor, Contenido, fecha)
            VALUES (?, ?, ?)";

    $consulta = $conexion->prepare($sql);
    $consulta->execute([
        $autor,
        $contenido,
        $fecha
    ]);

    header('Location: index.php?pagina=testimonios');
    exit;
}

$sql = "SELECT Id, Nombre FROM socio ORDER BY Nombre";
$consulta = $conexion->prepare($sql);
$consulta->execute();
$socios = $consulta->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT testimonio.*, socio.Nombre
        FROM testimonio
        INNER JOIN socio ON testimonio.Autor = socio.Id
        ORDER BY testimonio.fecha DESC";

$consulta = $conexion->prepare($sql);
$consulta->execute();

$testimonios = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>

<main class="contenedor">

    <h2>Gestión de testimonios</h2>

    <section>

        <h3>Añadir nuevo testimonio</h3>

        <form method="POST">

            <label>Socio:</label>

            <select name="autor" required>

                <option value="">Selecciona un socio</option>

                <?php foreach ($socios as $socio): ?>

                    <option value="<?= $socio['Id'] ?>">
                        <?= htmlspecialchars($socio['Nombre']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Contenido del testimonio:</label>

            <textarea name="contenido" rows="5" required></textarea>

            <label>Fecha:</label>

            <input
                type="date"
                name="fecha"
                value="<?= date('Y-m-d') ?>"
                required
            >

            <button type="submit">Añadir testimonio</button>

        </form>

    </section>

    <section>

        <h3>Todos los testimonios</h3>

        <?php if (count($testimonios) > 0): ?>

            <?php foreach ($testimonios as $testimonio): ?>

                <div class="socio">

                    <div>

                        <h4>
                            <?= htmlspecialchars($testimonio['Nombre']) ?>
                        </h4>

                        <p>
                            <?= nl2br(htmlspecialchars($testimonio['Contenido'])) ?>
                        </p>

                        <p>
                            Fecha:
                            <?= htmlspecialchars($testimonio['fecha']) ?>
                        </p>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Todavía no hay testimonios.</p>

        <?php endif; ?>

    </section>

</main>
