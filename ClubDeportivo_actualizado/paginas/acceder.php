<?php
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    $consulta = $conexion->prepare("SELECT Id, Nombre, usuario, password, Tipo FROM socio WHERE usuario = ?");
    $consulta->execute([$usuario]);
    $datos = $consulta->fetch(PDO::FETCH_ASSOC);

    if ($datos && password_verify($password, $datos['password'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'id' => (int)$datos['Id'],
            'nombre' => $datos['Nombre'],
            'usuario' => $datos['usuario'],
            'tipo' => $datos['Tipo']
        ];
        header('Location: index.php?pagina=inicio');
        exit;
    } else {
        $mensaje = 'El usuario o la contraseña no son correctos.';
    }
}
?>
<main class="contenedor">
<section>
    <h2>Acceder</h2>
    <?php if ($mensaje): ?><p class="error"><?= h($mensaje) ?></p><?php endif; ?>
    <form method="POST">
        <label>Nombre de usuario:</label>
        <input type="text" name="usuario" required>
        <label>Contraseña:</label>
        <input type="password" name="password" required>
        <button type="submit">Entrar</button>
    </form>
</section>
</main>
