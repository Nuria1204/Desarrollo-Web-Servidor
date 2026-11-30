<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $accion = $_POST['accion'];

    if ($accion == 'insertar') {

        $nombre = $_POST['nombre'];
        $edad = $_POST['edad'];
        $usuario = $_POST['usuario'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $telefono = $_POST['telefono'];
        $foto = null;

        if (!empty($_FILES['foto']['name'])) {

            $nombreFoto = time() . '_' . basename($_FILES['foto']['name']);
            $ruta = 'img/' . $nombreFoto;

            if (move_uploaded_file($_FILES['foto']['tmp_name'], '../' . $ruta)) {
                $foto = $ruta;
            }
        }

        $sql = "INSERT INTO socio
                (Nombre, Edad, usuario, password, Telefono, Foto)
                VALUES (?, ?, ?, ?, ?, ?)";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([
            $nombre,
            $edad,
            $usuario,
            $password,
            $telefono,
            $foto
        ]);

        header('Location: index.php?pagina=socios');
        exit;
    }

    if ($accion == 'modificar') {

        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $edad = $_POST['edad'];
        $usuario = $_POST['usuario'];
        $telefono = $_POST['telefono'];
        $sql = "SELECT Foto FROM socio WHERE Id = ?";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([$id]);
        $socioActual = $consulta->fetch(PDO::FETCH_ASSOC);

        $foto = $socioActual['Foto'];

        if (!empty($_FILES['foto']['name'])) {

            $nombreFoto = time() . '_' . basename($_FILES['foto']['name']);
            $ruta = 'img/' . $nombreFoto;

            if (move_uploaded_file($_FILES['foto']['tmp_name'], '../' . $ruta)) {
                $foto = $ruta;
            }
        }

        if (!empty($_POST['password'])) {

            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $sql = "UPDATE socio SET
                    Nombre = ?, Edad = ?, usuario = ?,
                    password = ?, Telefono = ?, Foto = ?
                    WHERE Id = ?";

            $consulta = $conexion->prepare($sql);
            $consulta->execute([
                $nombre,
                $edad,
                $usuario,
                $password,
                $telefono,
                $foto,
                $id
            ]);

        } else {

            $sql = "UPDATE socio SET
                    Nombre = ?, Edad = ?, usuario = ?,
                    Telefono = ?, Foto = ?
                    WHERE Id = ?";

            $consulta = $conexion->prepare($sql);
            $consulta->execute([
                $nombre,
                $edad,
                $usuario,
                $telefono,
                $foto,
                $id
            ]);
        }

        header('Location: index.php?pagina=socios');
        exit;
    }
}

$socioEditar = null;

if (isset($_GET['editar'])) {

    $sql = "SELECT * FROM socio WHERE Id = ?";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([$_GET['editar']]);

    $socioEditar = $consulta->fetch(PDO::FETCH_ASSOC);
}

$busqueda = $_GET['buscar'] ?? '';

if ($busqueda != '') {

    $sql = "SELECT * FROM socio
            WHERE Nombre LIKE ? OR Telefono LIKE ?
            ORDER BY Nombre";

    $consulta = $conexion->prepare($sql);
    $consulta->execute([
        "%$busqueda%",
        "%$busqueda%"
    ]);

} else {

    $sql = "SELECT * FROM socio ORDER BY Nombre";

    $consulta = $conexion->prepare($sql);
    $consulta->execute();
}

$socios = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>

<main class="contenedor">

    <h2>Gestión de socios</h2>

    <section>

        <h3>Buscar socios</h3>

        <form action="index.php" method="GET">

            <input type="hidden" name="pagina" value="socios">

            <input
                type="text"
                name="buscar"
                placeholder="Nombre o teléfono"
                value="<?= htmlspecialchars($busqueda) ?>"
            >

            <button type="submit">Buscar</button>

            <a href="index.php?pagina=socios">Ver todos</a>

        </form>

    </section>

    <section>

        <h3>
            <?= $socioEditar ? 'Modificar socio' : 'Añadir nuevo socio' ?>
        </h3>

        <form method="POST" enctype="multipart/form-data">

            <input
                type="hidden"
                name="accion"
                value="<?= $socioEditar ? 'modificar' : 'insertar' ?>"
            >

            <?php if ($socioEditar): ?>

                <input
                    type="hidden"
                    name="id"
                    value="<?= $socioEditar['Id'] ?>"
                >

            <?php endif; ?>

            <label>Nombre:</label>
            <input
                type="text"
                name="nombre"
                required
                value="<?= htmlspecialchars($socioEditar['Nombre'] ?? '') ?>"
            >

            <label>Edad:</label>
            <input
                type="number"
                name="edad"
                required
                value="<?= htmlspecialchars($socioEditar['Edad'] ?? '') ?>"
            >

            <label>Usuario:</label>
            <input
                type="text"
                name="usuario"
                required
                value="<?= htmlspecialchars($socioEditar['usuario'] ?? '') ?>"
            >

            <label>Contraseña:</label>
            <input
                type="password"
                name="password"
                <?= $socioEditar ? '' : 'required' ?>
                placeholder="<?= $socioEditar ? 'Dejar vacío para mantener la actual' : '' ?>"
            >

            <label>Teléfono:</label>
            <input
                type="text"
                name="telefono"
                required
                value="<?= htmlspecialchars($socioEditar['Telefono'] ?? '') ?>"
            >

            <label>Fotografía:</label>
            <input type="file" name="foto" accept="image/*">

            <?php if (!empty($socioEditar['Foto'])): ?>

                <p>Fotografía actual:</p>
                <img
                    src="<?= htmlspecialchars($socioEditar['Foto']) ?>"
                    width="80"
                    alt="Foto del socio"
                >

            <?php endif; ?>

            <button type="submit">
                <?= $socioEditar ? 'Guardar cambios' : 'Añadir socio' ?>
            </button>

            <?php if ($socioEditar): ?>

                <a href="index.php?pagina=socios">Cancelar</a>

            <?php endif; ?>

        </form>

    </section>

    <section>

        <h3>Listado de socios</h3>

        <?php if (count($socios) > 0): ?>

            <?php foreach ($socios as $socio): ?>

                <div class="socio">

                    <?php if (!empty($socio['Foto'])): ?>

                        <img
                            src="<?= htmlspecialchars($socio['Foto']) ?>"
                            width="80"
                            alt="Foto de <?= htmlspecialchars($socio['Nombre']) ?>"
                        >

                    <?php endif; ?>

                    <div>

                        <h4><?= htmlspecialchars($socio['Nombre']) ?></h4>

                        <p>Edad: <?= htmlspecialchars($socio['Edad']) ?> años</p>

                        <p>Usuario: <?= htmlspecialchars($socio['usuario']) ?></p>

                        <p>Teléfono: <?= htmlspecialchars($socio['Telefono']) ?></p>

                        <a href="index.php?pagina=socios&editar=<?= $socio['Id'] ?>">
                            Modificar
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No se han encontrado socios.</p>

        <?php endif; ?>

    </section>

</main>
