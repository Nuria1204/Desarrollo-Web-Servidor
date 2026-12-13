<?php
exigirAcceso();
$idUsuario=(int)$_SESSION['usuario']['id'];
$esAdmin=esAdmin();
$mensaje='';
if($_SERVER['REQUEST_METHOD']==='POST' && $esAdmin){
    $accion=$_POST['accion']??'';
    if($accion==='crear'){
        $socio=(int)$_POST['socio'];$servicio=(int)$_POST['servicio'];$fecha=$_POST['fecha'];$hora=$_POST['hora'];
        if($fecha<date('Y-m-d')){$mensaje='No puedes crear citas en fechas pasadas.';}
        else{
            $q=$conexion->prepare("SELECT COUNT(*) FROM citas WHERE socio=? AND Fecha=? AND Hora=?");$q->execute([$socio,$fecha,$hora]);
            if($q->fetchColumn()>0){$mensaje='Ese socio ya tiene una cita a esa hora.';}
            else{$conexion->prepare("INSERT INTO citas(socio,servicio,Fecha,Hora) VALUES(?,?,?,?)")->execute([$socio,$servicio,$fecha,$hora]);header('Location: index.php?pagina=citas');exit;}
        }
    }
    if($accion==='borrar'){
        $conexion->prepare("DELETE FROM citas WHERE socio=? AND Fecha=? AND Hora=? AND Fecha>CURDATE()")->execute([(int)$_POST['socio'],$_POST['fecha'],$_POST['hora']]);
        header('Location: index.php?pagina=citas');exit;
    }
}
$mes=$_GET['mes']??date('Y-m');if(!preg_match('/^\d{4}-\d{2}$/',$mes))$mes=date('Y-m');
$fechaMes=DateTime::createFromFormat('!Y-m-d',$mes.'-01');if(!$fechaMes || $fechaMes->format('Y-m')!==$mes){$mes=date('Y-m');$fechaMes=new DateTime(date('Y-m-01'));}
$inicio=$fechaMes->format('Y-m-01');$fin=$fechaMes->format('Y-m-t');
$sql="SELECT c.*,s.Nombre,s.Telefono,v.Descripcion FROM citas c JOIN socio s ON c.socio=s.Id JOIN servicio v ON c.servicio=v.Id WHERE c.Fecha BETWEEN ? AND ?";
$params=[$inicio,$fin];if(!$esAdmin){$sql.=" AND c.socio=?";$params[]=$idUsuario;}
$sql.=" ORDER BY c.Fecha,c.Hora";$q=$conexion->prepare($sql);$q->execute($params);$citas=$q->fetchAll(PDO::FETCH_ASSOC);
$porDia=[];foreach($citas as $c){$d=(int)date('j',strtotime($c['Fecha']));$porDia[$d][]=$c;}
$seleccion=$_GET['fecha']??'';$citasDia=[];
if($seleccion){foreach($citas as $c){if($c['Fecha']===$seleccion)$citasDia[]=$c;}}
$mesAnterior=(clone $fechaMes)->modify('-1 month')->format('Y-m');
$mesSiguiente=(clone $fechaMes)->modify('+1 month')->format('Y-m');
$nombresMes=[1=>'Enero',2=>'Febrero',3=>'Marzo',4=>'Abril',5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre'];
?>
<main class="contenedor"><section>
<h2><?= $esAdmin?'Calendario de citas':'Mis citas' ?></h2>
<?php if($mensaje): ?><p class="error"><?= h($mensaje) ?></p><?php endif; ?>
<div class="calendario-navegacion"><a href="index.php?pagina=citas&mes=<?= $mesAnterior ?>">Mes anterior</a>
<h3><?= $nombresMes[(int)$fechaMes->format('n')] ?> <?= $fechaMes->format('Y') ?></h3>
<a href="index.php?pagina=citas&mes=<?= $mesSiguiente ?>">Mes siguiente</a></div>
<div class="calendario"><?php foreach(['Lun','Mar','Mié','Jue','Vie','Sáb','Dom'] as $d): ?><div class="dia-semana"><?= $d ?></div><?php endforeach; ?>
<?php for($i=1;$i<(int)$fechaMes->format('N');$i++): ?><div class="dia-vacio"></div><?php endfor; ?>
<?php for($d=1;$d<=(int)$fechaMes->format('t');$d++): ?><div class="dia-calendario"><strong><?= $d ?></strong>
<?php if(isset($porDia[$d])): ?><a href="index.php?pagina=citas&mes=<?= $mes ?>&fecha=<?= $mes.'-'.sprintf('%02d',$d) ?>"><?= count($porDia[$d]) ?> cita(s)</a><?php endif; ?></div><?php endfor; ?>
</div>
<?php if($seleccion): ?><h3>Citas del <?= h($seleccion) ?></h3><?php foreach($citasDia as $c): ?><article class="cita"><p><strong>Servicio:</strong> <?= h($c['Descripcion']) ?></p><p><strong>Fecha:</strong> <?= h($c['Fecha']) ?> — <strong>Hora:</strong> <?= h($c['Hora']) ?></p>
<?php if($esAdmin): ?><p>Socio: <?= h($c['Nombre']) ?> | Teléfono: <?= h($c['Telefono']) ?></p><form method="POST"><input type="hidden" name="accion" value="borrar"><input type="hidden" name="socio" value="<?= $c['socio'] ?>"><input type="hidden" name="fecha" value="<?= h($c['Fecha']) ?>"><input type="hidden" name="hora" value="<?= h($c['Hora']) ?>"><button>Cancelar cita futura</button></form><?php endif; ?></article><?php endforeach; ?><?php if(!$citasDia): ?><p>No hay citas ese día.</p><?php endif; ?><?php endif; ?>
</section>
<?php if($esAdmin): ?>
<section><h3>Crear cita</h3><form method="POST"><input type="hidden" name="accion" value="crear"><label>Socio:</label><select name="socio" required><?php foreach($conexion->query("SELECT Id,Nombre FROM socio WHERE Id<>0 ORDER BY Nombre") as $s): ?><option value="<?= $s['Id'] ?>"><?= h($s['Nombre']) ?></option><?php endforeach; ?></select>
<label>Servicio:</label><select name="servicio" required><?php foreach($conexion->query("SELECT Id,Descripcion FROM servicio ORDER BY Descripcion") as $v): ?><option value="<?= $v['Id'] ?>"><?= h($v['Descripcion']) ?></option><?php endforeach; ?></select>
<label>Fecha:</label><input type="date" name="fecha" min="<?= date('Y-m-d') ?>" required><label>Hora:</label><input type="time" name="hora" required><button>Crear cita</button></form></section>
<?php endif; ?>
<section><h3><?= $esAdmin?'Citas del mes':'Mis citas del mes' ?></h3><?php foreach($citas as $c): ?><article class="cita"><p><?= h($c['Fecha']) ?> a las <?= h($c['Hora']) ?> — <?= h($c['Descripcion']) ?></p><?php if($esAdmin): ?><p>Socio: <?= h($c['Nombre']) ?></p><?php endif; ?></article><?php endforeach; ?><?php if(!$citas): ?><p>No hay citas para este mes.</p><?php endif; ?></section>
</main>
