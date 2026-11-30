<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $accion = $_POST['accion'];

    if ($accion == 'insertar') {

        $descripcion = $_POST['descripcion'];
        $duracion = $_POST['duracion'];
        $precio = $_POST['precio'];

        $sql = "INSERT INTO servicio (Descripcion, Duracion, Precio)
                VALUES (?, ?, ?)";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([
            $descripcion,
            $duracion,
            $precio
        ]);

        header('Location: index.php?pagina=servicios');
        exit;
    }

    if ($accion == 'modificar') {

        $id = $_POST['id'];
        $descripcion = $_POST['descripcion'];
        $duracion = $_POST['duracion'];
        $precio = $_POST['precio'];

        $sql = "UPDATE servicio
                SET Descripcion = ?, Duracion = ?, Precio = ?
                WHERE Id = ?";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([
            $descripcion,
            $duracion,
            $precio,
            $id
        ]);

        header('Location: index.php?pagina=servicios');
        exit;
    }
}

$servicioEditar = null;

if (isset($_GET['editar'])) {

    $sql = "SELECT * FROM servicio WHERE Id = ?";

    $consulta = $conexion->prepare($sql);
    $consulta->execute([$_GET['editar']]);

    $servicioEditar = $consulta->fetch(PDO::FETCH_ASSOC);
}

$busqueda = $_GET['buscar'] ?? '';

if ($busqueda != '') {

    $sql = "SELECT * FROM servicio
            WHERE Descripcion LIKE ?
            ORDER BY Descripcion";

    $consulta = $conexion->prepare($sql);
    $consulta->execute(["%$busqueda%"]);

} else {

    $sql = "SELECT * FROM servicio ORDER BY Descripcion";

    $consulta = $conexion->prepare($sql);
    $consulta->execute();
}

$servicios = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>

<main class="contenedor">

    <h2>Gestión de servicios</h2>

    <section>

        <h3>Buscar servicio</h3>

        <form action="index.php" method="GET">

            <input type="hidden" name="pagina" value="servicios">

            <input
                type="text"
                name="buscar"
                placeholder="Nombre del servicio"
                value="<?= htmlspecialchars($busqueda) ?>"
            >

            <button type="submit">Buscar</button>

            <a href="index.php?pagina=servicios">Ver todos</a>

        </form>

    </section>

    <section>

        <h3>
            <?= $servicioEditar ? 'Modificar servicio' : 'Añadir servicio nuevo' ?>
        </h3>

        <form method="POST">

            <input
                type="hidden"
                name="accion"
                value="<?= $servicioEditar ? 'modificar' : 'insertar' ?>"
            >

            <?php if ($servicioEditar): ?>

                <input
                    type="hidden"
                    name="id"
                    value="<?= $servicioEditar['Id'] ?>"
                >

            <?php endif; ?>

            <label>Descripción:</label>

            <input
                type="text"
                name="descripcion"
                required
                value="<?= htmlspecialchars($servicioEditar['Descripcion'] ?? '') ?>"
            >

            <label>Duración (minutos):</label>

            <input
                type="number"
                name="duracion"
                required
                value="<?= htmlspecialchars($servicioEditar['Duracion'] ?? '') ?>"
            >

            <label>Precio (€):</label>

            <input
                type="number"
                name="precio"
                step="0.01"
                required
                value="<?= htmlspecialchars($servicioEditar['Precio'] ?? '') ?>"
            >

            <button type="submit">
                <?= $servicioEditar ? 'Guardar cambios' : 'Añadir servicio' ?>
            </button>

            <?php if ($servicioEditar): ?>

                <a href="index.php?pagina=servicios">Cancelar</a>

            <?php endif; ?>

        </form>

    </section>

    <section>

        <h3>Servicios disponibles</h3>

        <?php if (count($servicios) > 0): ?>

            <?php foreach ($servicios as $servicio): ?>

                <div class="socio">

                    <div>

                        <h4><?= htmlspecialchars($servicio['Descripcion']) ?></h4>

                        <p>
                            Duración:
                            <?= htmlspecialchars($servicio['Duracion']) ?> minutos
                        </p>

                        <p>
                            Precio:
                            <?= htmlspecialchars($servicio['Precio']) ?> €
                        </p>

                        <a href="index.php?pagina=servicios&editar=<?= $servicio['Id'] ?>">
                            Modificar
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No se han encontrado servicios.</p>

        <?php endif; ?>

    </section>

</main>
