<?php
if (esAdmin() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'guardar') {
        $descripcion = trim($_POST['descripcion']);
        $duracion = (int)$_POST['duracion'];
        $precio = (float)$_POST['precio'];
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $conexion->prepare("UPDATE servicio SET Descripcion=?, Duracion=?, Precio=? WHERE Id=?")->execute([$descripcion,$duracion,$precio,$id]);
        } else {
            $conexion->prepare("INSERT INTO servicio (Descripcion,Duracion,Precio) VALUES (?,?,?)")->execute([$descripcion,$duracion,$precio]);
        }
        header('Location: index.php?pagina=servicios'); exit;
    }
    if ($accion === 'borrar') {
        $conexion->prepare("DELETE FROM servicio WHERE Id=?")->execute([(int)$_POST['id']]);
        header('Location: index.php?pagina=servicios'); exit;
    }
}
$editar = null;
if (esAdmin() && isset($_GET['editar'])) {
    $q=$conexion->prepare("SELECT * FROM servicio WHERE Id=?"); $q->execute([(int)$_GET['editar']]); $editar=$q->fetch(PDO::FETCH_ASSOC);
}
$servicios=$conexion->query("SELECT * FROM servicio ORDER BY Descripcion")->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="contenedor">
<section><h2>Servicios disponibles</h2>
<?php if (esAdmin()): ?>
<h3><?= $editar ? 'Modificar servicio' : 'Añadir servicio' ?></h3>
<form method="POST">
<input type="hidden" name="accion" value="guardar"><input type="hidden" name="id" value="<?= h($editar['Id'] ?? 0) ?>">
<label>Descripción:</label><input name="descripcion" required value="<?= h($editar['Descripcion'] ?? '') ?>">
<label>Duración (minutos):</label><input type="number" name="duracion" min="1" required value="<?= h($editar['Duracion'] ?? '') ?>">
<label>Precio (€):</label><input type="number" name="precio" step="0.01" min="0" required value="<?= h($editar['Precio'] ?? '') ?>">
<button>Guardar</button>
</form>
<?php endif; ?>
<?php foreach ($servicios as $servicio): ?>
<article class="socio"><div><h3><?= h($servicio['Descripcion']) ?></h3><p>Duración: <?= h($servicio['Duracion']) ?> minutos</p><p>Precio: <?= h($servicio['Precio']) ?> €</p>
<?php if (esAdmin()): ?><a href="index.php?pagina=servicios&editar=<?= $servicio['Id'] ?>">Modificar</a>
<form method="POST" class="form-inline"><input type="hidden" name="accion" value="borrar"><input type="hidden" name="id" value="<?= $servicio['Id'] ?>"><button>Eliminar</button></form><?php endif; ?>
</div></article>
<?php endforeach; ?>
</section></main>
