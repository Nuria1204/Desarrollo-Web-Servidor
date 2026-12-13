<?php
exigirAcceso('socio');
$id = $_SESSION['usuario']['id'];
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $telefono = trim($_POST['telefono'] ?? '');
    $foto = null;

    $consulta = $conexion->prepare("SELECT Foto FROM socio WHERE Id = ?");
    $consulta->execute([$id]);
    $actual = $consulta->fetch(PDO::FETCH_ASSOC);
    $foto = $actual['Foto'];

    if (!empty($_FILES['foto']['name'])) {
        $extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (in_array($extension, ['jpg','jpeg','png','gif','webp'])) {
            $nombreFoto = 'socio_' . $id . '_' . time() . '.' . $extension;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], 'img/' . $nombreFoto)) {
                $foto = 'img/' . $nombreFoto;
            }
        }
    }

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE socio SET Telefono = ?, Foto = ?, password = ? WHERE Id = ?";
        $conexion->prepare($sql)->execute([$telefono, $foto, $password, $id]);
    } else {
        $sql = "UPDATE socio SET Telefono = ?, Foto = ? WHERE Id = ?";
        $conexion->prepare($sql)->execute([$telefono, $foto, $id]);
    }
    $mensaje = 'Tus datos se han actualizado.';
}

$consulta = $conexion->prepare("SELECT * FROM socio WHERE Id = ?");
$consulta->execute([$id]);
$socio = $consulta->fetch(PDO::FETCH_ASSOC);
?>
<main class="contenedor">
<section>
<h2>Mis datos personales</h2>
<?php if ($mensaje): ?><p><?= h($mensaje) ?></p><?php endif; ?>
<p><strong>Nombre:</strong> <?= h($socio['Nombre']) ?></p>
<p><strong>DNI:</strong> <?= h($socio['DNI']) ?></p>
<p><strong>Usuario:</strong> <?= h($socio['usuario']) ?></p>
<p><strong>Correo:</strong> <?= h($socio['Correo']) ?></p>
<form method="POST" enctype="multipart/form-data">
<label>Teléfono:</label><input name="telefono" value="<?= h($socio['Telefono']) ?>" required>
<label>Nueva contraseña (dejar vacía para no cambiarla):</label><input type="password" name="password">
<label>Fotografía:</label><input type="file" name="foto" accept="image/*">
<?php if ($socio['Foto']): ?><img src="<?= h($socio['Foto']) ?>" width="100" alt="Foto personal"><?php endif; ?>
<button type="submit">Guardar cambios</button>
</form>
</section>
</main>
