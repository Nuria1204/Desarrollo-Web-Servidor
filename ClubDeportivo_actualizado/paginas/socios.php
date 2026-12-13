<?php
exigirAcceso('admin');
$mensaje='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $accion=$_POST['accion']??'';
    if($accion==='guardar'){
        $id=(int)($_POST['id']??0); $nombre=trim($_POST['nombre']); $dni=trim($_POST['dni']); $edad=(int)$_POST['edad'];
        $usuario=trim($_POST['usuario']); $correo=trim($_POST['correo']); $telefono=trim($_POST['telefono']);
        if($id>0){
            if(!empty($_POST['password'])){
                $hash=password_hash($_POST['password'],PASSWORD_DEFAULT);
                $sql="UPDATE socio SET Nombre=?,DNI=?,Edad=?,usuario=?,Correo=?,Telefono=?,password=? WHERE Id=? AND Id<>0";
                $conexion->prepare($sql)->execute([$nombre,$dni,$edad,$usuario,$correo,$telefono,$hash,$id]);
            }else{
                $sql="UPDATE socio SET Nombre=?,DNI=?,Edad=?,usuario=?,Correo=?,Telefono=? WHERE Id=? AND Id<>0";
                $conexion->prepare($sql)->execute([$nombre,$dni,$edad,$usuario,$correo,$telefono,$id]);
            }
        } else {
            $hash=password_hash($_POST['password'],PASSWORD_DEFAULT);
            $conexion->prepare("INSERT INTO socio (Nombre,DNI,Edad,usuario,Correo,password,Telefono,Tipo) VALUES (?,?,?,?,?,?,?,'socio')")->execute([$nombre,$dni,$edad,$usuario,$correo,$hash,$telefono]);
        }
        header('Location: index.php?pagina=socios');exit;
    }
    if($accion==='borrar'){
        $id=(int)$_POST['id'];
        if($id!==0){$conexion->prepare("DELETE FROM socio WHERE Id=?")->execute([$id]);}
        header('Location: index.php?pagina=socios');exit;
    }
}
$editar=null;
if(isset($_GET['editar'])){$q=$conexion->prepare("SELECT * FROM socio WHERE Id=? AND Id<>0");$q->execute([(int)$_GET['editar']]);$editar=$q->fetch(PDO::FETCH_ASSOC);}
$socios=$conexion->query("SELECT * FROM socio WHERE Id<>0 ORDER BY Nombre")->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="contenedor"><section><h2>Gestión de socios</h2>
<h3><?= $editar?'Modificar socio':'Añadir socio' ?></h3>
<form method="POST"><input type="hidden" name="accion" value="guardar"><input type="hidden" name="id" value="<?= h($editar['Id']??0) ?>">
<label>Nombre:</label><input name="nombre" required value="<?= h($editar['Nombre']??'') ?>">
<label>DNI:</label><input name="dni" required value="<?= h($editar['DNI']??'') ?>">
<label>Edad:</label><input type="number" name="edad" min="1" required value="<?= h($editar['Edad']??'') ?>">
<label>Usuario:</label><input name="usuario" required value="<?= h($editar['usuario']??'') ?>">
<label>Correo:</label><input type="email" name="correo" value="<?= h($editar['Correo']??'') ?>">
<label>Teléfono:</label><input name="telefono" required value="<?= h($editar['Telefono']??'') ?>">
<label>Contraseña <?= $editar?'(vacía para mantener la actual)':'' ?>:</label><input type="password" name="password" <?= $editar?'':'required' ?>>
<button>Guardar</button></form>
<h3>Socios registrados</h3>
<?php foreach($socios as $s): ?><article class="cita"><p><strong><?= h($s['Nombre']) ?></strong> — <?= h($s['usuario']) ?></p><p>DNI: <?= h($s['DNI']) ?> | Teléfono: <?= h($s['Telefono']) ?></p>
<a href="index.php?pagina=socios&editar=<?= $s['Id'] ?>">Modificar</a>
<form method="POST" class="form-inline" onsubmit="return confirm('¿Eliminar este socio?')"><input type="hidden" name="accion" value="borrar"><input type="hidden" name="id" value="<?= $s['Id'] ?>"><button>Eliminar</button></form></article><?php endforeach; ?>
</section></main>
