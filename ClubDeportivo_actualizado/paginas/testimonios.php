<?php
$mensaje = '';
if (esSocio() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $contenido = trim($_POST['contenido'] ?? '');
    if ($contenido !== '') {
        $q = $conexion->prepare("INSERT INTO testimonio (Autor, Contenido, fecha) VALUES (?, ?, CURDATE())");
        $q->execute([$_SESSION['usuario']['id'], $contenido]);
        header('Location: index.php?pagina=testimonios'); exit;
    }
}
$sql = "SELECT testimonio.*, socio.Nombre FROM testimonio INNER JOIN socio ON testimonio.Autor=socio.Id ORDER BY testimonio.fecha DESC, testimonio.Id DESC";
$testimonios = $conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="contenedor"><section>
<h2>Testimonios</h2>
<?php if (esSocio()): ?>
<h3>Compartir mi experiencia</h3>
<form method="POST"><label>Tu testimonio:</label><textarea name="contenido" rows="5" required></textarea><button>Publicar testimonio</button></form>
<?php endif; ?>
<?php foreach ($testimonios as $t): ?>
<article class="cita"><h3><?= h($t['Nombre']) ?></h3><p><?= nl2br(h($t['Contenido'])) ?></p><small><?= h($t['fecha']) ?></small></article>
<?php endforeach; ?>
<?php if (!$testimonios): ?><p>Aún no hay testimonios.</p><?php endif; ?>
</section></main>
