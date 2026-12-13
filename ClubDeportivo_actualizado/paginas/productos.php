<?php

if(esAdmin() && $_SERVER['REQUEST_METHOD']==='POST'){
    $accion=$_POST['accion']??'';
    if($accion==='guardar'){
        $id=(int)($_POST['id']??0);$nombre=trim($_POST['nombre']);$descripcion=trim($_POST['descripcion']);$precio=(float)$_POST['precio'];$stock=(int)$_POST['stock'];
        if($id>0){$conexion->prepare("UPDATE producto SET Nombre=?,Descripcion=?,Precio=?,Stock=? WHERE Id=?")->execute([$nombre,$descripcion,$precio,$stock,$id]);}
        else{$conexion->prepare("INSERT INTO producto(Nombre,Descripcion,Precio,Stock) VALUES(?,?,?,?)")->execute([$nombre,$descripcion,$precio,$stock]);}
        header('Location: index.php?pagina=productos');exit;
    }
    if($accion==='borrar'){$conexion->prepare("DELETE FROM producto WHERE Id=?")->execute([(int)$_POST['id']]);header('Location: index.php?pagina=productos');exit;}
}
$editar=null;if(esAdmin()&&isset($_GET['editar'])){$q=$conexion->prepare("SELECT * FROM producto WHERE Id=?");$q->execute([(int)$_GET['editar']]);$editar=$q->fetch(PDO::FETCH_ASSOC);}
$productos=$conexion->query("SELECT * FROM producto ORDER BY Nombre")->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="contenedor"><section><h2>Productos</h2>
<?php if(esAdmin()): ?><h3><?= $editar?'Modificar producto':'Añadir producto' ?></h3>
<form method="POST"><input type="hidden" name="accion" value="guardar"><input type="hidden" name="id" value="<?= h($editar['Id']??0) ?>">
<label>Nombre:</label><input name="nombre" required value="<?= h($editar['Nombre']??'') ?>"><label>Descripción:</label><textarea name="descripcion" required><?= h($editar['Descripcion']??'') ?></textarea>
<label>Precio (€):</label><input type="number" step="0.01" min="0" name="precio" required value="<?= h($editar['Precio']??'') ?>"><label>Unidades disponibles:</label><input type="number" min="0" name="stock" required value="<?= h($editar['Stock']??'0') ?>"><button>Guardar producto</button></form><?php endif; ?>
<?php foreach($productos as $p): ?><article class="cita"><h3><?= h($p['Nombre']) ?></h3><p><?= h($p['Descripcion']) ?></p><p>Precio: <?= h($p['Precio']) ?> €</p><p>Disponibles: <?= h($p['Stock']) ?></p>
<?php if(esAdmin()): ?><a href="index.php?pagina=productos&editar=<?= $p['Id'] ?>">Modificar</a><form method="POST" class="form-inline"><input type="hidden" name="accion" value="borrar"><input type="hidden" name="id" value="<?= $p['Id'] ?>"><button>Eliminar</button></form><?php endif; ?></article><?php endforeach; ?>
<?php if(!$productos): ?><p>No hay productos registrados.</p><?php endif; ?>
</section></main>
