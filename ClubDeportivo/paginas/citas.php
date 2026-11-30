<?php

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $accion = $_POST['accion'];

    if ($accion == 'insertar') {

        $socio = $_POST['socio'];
        $servicio = $_POST['servicio'];
        $fecha = $_POST['fecha'];
        $hora = $_POST['hora'];

        if ($fecha < date('Y-m-d')) {

            $mensaje = 'No se pueden crear citas en fechas pasadas.';

        } else {

            $sql = "SELECT * FROM citas
                    WHERE socio = ? AND Fecha = ? AND Hora = ?";

            $consulta = $conexion->prepare($sql);
            $consulta->execute([$socio, $fecha, $hora]);

            if ($consulta->fetch()) {

                $mensaje = 'Este socio ya tiene una cita en esa fecha y hora.';

            } else {

                $sql = "INSERT INTO citas (socio, servicio, Fecha, Hora)
                        VALUES (?, ?, ?, ?)";

                $consulta = $conexion->prepare($sql);
                $consulta->execute([
                    $socio,
                    $servicio,
                    $fecha,
                    $hora
                ]);

                header('Location: index.php?pagina=citas');
                exit;
            }
        }
    }

    if ($accion == 'borrar') {

        $socio = $_POST['socio'];
        $fecha = $_POST['fecha'];
        $hora = $_POST['hora'];

        // Solo se pueden borrar citas de días futuros
        $sql = "DELETE FROM citas
                WHERE socio = ? AND Fecha = ?
                AND Hora = ? AND Fecha > CURDATE()";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([$socio, $fecha, $hora]);

        header('Location: index.php?pagina=citas');
        exit;
    }
}

$sql = "SELECT Id, Nombre FROM socio ORDER BY Nombre";
$consulta = $conexion->prepare($sql);
$consulta->execute();
$socios = $consulta->fetchAll(PDO::FETCH_ASSOC);
$sql = "SELECT Id, Descripcion FROM servicio ORDER BY Descripcion";
$consulta = $conexion->prepare($sql);
$consulta->execute();
$servicios = $consulta->fetchAll(PDO::FETCH_ASSOC);
$mes = $_GET['mes'] ?? date('Y-m');

if (!preg_match('/^\d{4}-\d{2}$/', $mes)) {
    $mes = date('Y-m');
}

$fechaMes = DateTime::createFromFormat('!Y-m-d', $mes . '-01');

if (!$fechaMes || $fechaMes->format('Y-m') != $mes) {
    $mes = date('Y-m');
    $fechaMes = new DateTime(date('Y-m-01'));
}

$primerDia = clone $fechaMes;
$ultimoDia = clone $fechaMes;
$diasMes = (int) $fechaMes->format('t');
$diaSemana = (int) $fechaMes->format('N');
$mesAnterior = (clone $fechaMes)->modify('-1 month')->format('Y-m');
$mesSiguiente = (clone $fechaMes)->modify('+1 month')->format('Y-m');

$nombresMeses = [
    1 => 'Enero',
    2 => 'Febrero',
    3 => 'Marzo',
    4 => 'Abril',
    5 => 'Mayo',
    6 => 'Junio',
    7 => 'Julio',
    8 => 'Agosto',
    9 => 'Septiembre',
    10 => 'Octubre',
    11 => 'Noviembre',
    12 => 'Diciembre'
];

$nombreMes = $nombresMeses[(int) $fechaMes->format('n')];
$fechaInicio = $fechaMes->format('Y-m-01');
$fechaFin = $fechaMes->format('Y-m-t');

$sql = "SELECT citas.*, socio.Nombre, socio.Telefono,
        servicio.Descripcion
        FROM citas
        INNER JOIN socio ON citas.socio = socio.Id
        INNER JOIN servicio ON citas.servicio = servicio.Id
        WHERE citas.Fecha BETWEEN ? AND ?
        ORDER BY citas.Fecha, citas.Hora";

$consulta = $conexion->prepare($sql);
$consulta->execute([$fechaInicio, $fechaFin]);
$citasMes = $consulta->fetchAll(PDO::FETCH_ASSOC);
$citasPorDia = [];

foreach ($citasMes as $cita) {

    $dia = (int) date('j', strtotime($cita['Fecha']));

    $citasPorDia[$dia][] = $cita;
}

$busqueda = trim($_GET['buscar'] ?? '');
$citasBuscar = [];

if ($busqueda != '') {

    $sql = "SELECT citas.*, socio.Nombre, socio.Telefono,
            servicio.Descripcion
            FROM citas
            INNER JOIN socio ON citas.socio = socio.Id
            INNER JOIN servicio ON citas.servicio = servicio.Id
            WHERE socio.Nombre LIKE ?
            OR servicio.Descripcion LIKE ?
            OR citas.Fecha LIKE ?
            ORDER BY citas.Fecha, citas.Hora";

    $consulta = $conexion->prepare($sql);

    $consulta->execute([
        "%$busqueda%",
        "%$busqueda%",
        "%$busqueda%"
    ]);

    $citasBuscar = $consulta->fetchAll(PDO::FETCH_ASSOC);
}

$fechaSeleccionada = $_GET['fecha'] ?? '';
$citasDia = [];

if ($fechaSeleccionada != '' &&
    DateTime::createFromFormat('!Y-m-d', $fechaSeleccionada)) {

    $sql = "SELECT citas.*, socio.Nombre, socio.Telefono,
            servicio.Descripcion
            FROM citas
            INNER JOIN socio ON citas.socio = socio.Id
            INNER JOIN servicio ON citas.servicio = servicio.Id
            WHERE citas.Fecha = ?
            ORDER BY citas.Hora";

    $consulta = $conexion->prepare($sql);
    $consulta->execute([$fechaSeleccionada]);

    $citasDia = $consulta->fetchAll(PDO::FETCH_ASSOC);
}

?>

<main class="contenedor">

    <h2>Gestión de citas</h2>

    <?php if ($mensaje != ''): ?>

        <section>
            <p><?= htmlspecialchars($mensaje) ?></p>
        </section>

    <?php endif; ?>

    <section>

        <h3>Calendario de citas</h3>

        <div class="calendario-navegacion">

            <a href="index.php?pagina=citas&mes=<?= $mesAnterior ?>">
                Mes anterior
            </a>

            <h3><?= $nombreMes ?> <?= $fechaMes->format('Y') ?></h3>

            <a href="index.php?pagina=citas&mes=<?= $mesSiguiente ?>">
                Mes siguiente
            </a>

        </div>

        <div class="calendario">

            <?php

            $diasSemana = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];

            foreach ($diasSemana as $diaNombre):

            ?>

                <div class="dia-semana">
                    <?= $diaNombre ?>
                </div>

            <?php endforeach; ?>

            <?php for ($i = 1; $i < $diaSemana; $i++): ?>

                <div class="dia-vacio"></div>

            <?php endfor; ?>

            <?php for ($dia = 1; $dia <= $diasMes; $dia++): ?>

                <div class="dia-calendario">

                    <strong><?= $dia ?></strong>

                    <?php if (isset($citasPorDia[$dia])): ?>

                        <a href="index.php?pagina=citas&mes=<?= $mes ?>&fecha=<?= $fechaMes->format('Y-m-') . sprintf('%02d', $dia) ?>">

                            <?= count($citasPorDia[$dia]) ?>
                            cita(s)

                        </a>

                    <?php endif; ?>

                </div>

            <?php endfor; ?>

        </div>

        <p>Selecciona un día que tenga citas para consultar sus detalles.</p>

    </section>

    <?php if ($fechaSeleccionada != ''): ?>

        <section>

            <h3>Citas del día <?= htmlspecialchars($fechaSeleccionada) ?></h3>

            <?php if (count($citasDia) > 0): ?>

                <?php foreach ($citasDia as $cita): ?>

                    <div class="cita">

                        <p><strong>Hora:</strong> <?= htmlspecialchars($cita['Hora']) ?></p>

                        <p><strong>Socio:</strong> <?= htmlspecialchars($cita['Nombre']) ?></p>

                        <p><strong>Teléfono:</strong> <?= htmlspecialchars($cita['Telefono']) ?></p>

                        <p><strong>Servicio:</strong> <?= htmlspecialchars($cita['Descripcion']) ?></p>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No hay citas para este día.</p>

            <?php endif; ?>

            <a href="index.php?pagina=citas&mes=<?= $mes ?>">
                Volver al calendario
            </a>

        </section>

    <?php endif; ?>

    <section>

        <h3>Buscar citas</h3>

        <form action="index.php" method="GET">

            <input type="hidden" name="pagina" value="citas">

            <input
                type="text"
                name="buscar"
                placeholder="Nombre, servicio o fecha (AAAA-MM-DD)"
                value="<?= htmlspecialchars($busqueda) ?>"
            >

            <button type="submit">Buscar</button>

            <a href="index.php?pagina=citas">Ver todas</a>

        </form>

        <?php if ($busqueda != ''): ?>

            <h4>Resultados de búsqueda</h4>

            <?php if (count($citasBuscar) > 0): ?>

                <?php foreach ($citasBuscar as $cita): ?>

                    <div class="cita">

                        <p><strong>Fecha:</strong> <?= htmlspecialchars($cita['Fecha']) ?></p>

                        <p><strong>Hora:</strong> <?= htmlspecialchars($cita['Hora']) ?></p>

                        <p><strong>Socio:</strong> <?= htmlspecialchars($cita['Nombre']) ?></p>

                        <p><strong>Teléfono:</strong> <?= htmlspecialchars($cita['Telefono']) ?></p>

                        <p><strong>Servicio:</strong> <?= htmlspecialchars($cita['Descripcion']) ?></p>

                        <?php if ($cita['Fecha'] > date('Y-m-d')): ?>

                            <form method="POST">

                                <input type="hidden" name="accion" value="borrar">
                                <input type="hidden" name="socio" value="<?= $cita['socio'] ?>">
                                <input type="hidden" name="fecha" value="<?= $cita['Fecha'] ?>">
                                <input type="hidden" name="hora" value="<?= $cita['Hora'] ?>">

                                <button type="submit">
                                    Cancelar y borrar cita
                                </button>

                            </form>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No se han encontrado citas.</p>

            <?php endif; ?>

        <?php endif; ?>

    </section>

    <section>

        <h3>Crear nueva cita</h3>

        <form method="POST">

            <input type="hidden" name="accion" value="insertar">

            <label>Socio:</label>

            <select name="socio" required>

                <option value="">Selecciona un socio</option>

                <?php foreach ($socios as $socio): ?>

                    <option value="<?= $socio['Id'] ?>">
                        <?= htmlspecialchars($socio['Nombre']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Servicio:</label>

            <select name="servicio" required>

                <option value="">Selecciona un servicio</option>

                <?php foreach ($servicios as $servicio): ?>

                    <option value="<?= $servicio['Id'] ?>">
                        <?= htmlspecialchars($servicio['Descripcion']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Fecha:</label>

            <input
                type="date"
                name="fecha"
                min="<?= date('Y-m-d') ?>"
                required
            >

            <label>Hora:</label>

            <input
                type="time"
                name="hora"
                required
            >

            <button type="submit">Crear cita</button>

        </form>

    </section>

    <section>

        <h3>Todas las citas de <?= $nombreMes ?></h3>

        <?php if (count($citasMes) > 0): ?>

            <?php foreach ($citasMes as $cita): ?>

                <div class="cita">

                    <p><strong>Fecha:</strong> <?= htmlspecialchars($cita['Fecha']) ?></p>

                    <p><strong>Hora:</strong> <?= htmlspecialchars($cita['Hora']) ?></p>

                    <p><strong>Socio:</strong> <?= htmlspecialchars($cita['Nombre']) ?></p>

                    <p><strong>Teléfono:</strong> <?= htmlspecialchars($cita['Telefono']) ?></p>

                    <p><strong>Servicio:</strong> <?= htmlspecialchars($cita['Descripcion']) ?></p>

                    <?php if ($cita['Fecha'] > date('Y-m-d')): ?>

                        <form method="POST">

                            <input type="hidden" name="accion" value="borrar">
                            <input type="hidden" name="socio" value="<?= $cita['socio'] ?>">
                            <input type="hidden" name="fecha" value="<?= $cita['Fecha'] ?>">
                            <input type="hidden" name="hora" value="<?= $cita['Hora'] ?>">

                            <button type="submit">
                                Cancelar y borrar cita
                            </button>

                        </form>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No hay citas para este mes.</p>

        <?php endif; ?>

    </section>

</main>
