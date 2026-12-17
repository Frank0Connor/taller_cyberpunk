<?php
require 'db.php'; exigir();
$id = (int)($_GET['id'] ?? 0);
$q = $db->prepare("SELECT r.*, v.modelo, v.color, c.*, CONCAT(m.nombre,' ',m.apellidos) AS mecanico FROM Reparaciones r JOIN Vehiculos v USING(placas) JOIN Clientes c USING(CURP) LEFT JOIN Mecanicos m USING(idMecanico) WHERE r.idReparacion = ? AND r.estatus = 'terminada'");
$q->execute([$id]); $r = $q->fetch();
if (!$r) { aviso('La reparación debe estar terminada para facturar.'); header("Location: hoja.php?id=$id"); exit; }

// Se genera una sola vez: subtotal + IVA 16 % = total en pesos
$sub = (float)$db->query("SELECT COALESCE((SELECT SUM(importe) FROM Detalle_Reparacion WHERE idReparacion=$id),0) + COALESCE((SELECT SUM(costo) FROM Mano_Obra WHERE idReparacion=$id),0)")->fetchColumn();
if ($sub <= 0) { aviso('Agrega refacciones o mano de obra antes de facturar.'); header("Location: hoja.php?id=$id"); exit; }
$iva = round($sub * 0.16, 2);
$db->prepare('INSERT IGNORE INTO Facturas(idReparacion,fecha,subtotal,iva,total) VALUES (?,NOW(),?,?,?)')->execute([$id, $sub, $iva, $sub + $iva]);
$db->prepare('UPDATE Reparaciones SET fechaSalida = COALESCE(fechaSalida, CURDATE()) WHERE idReparacion = ?')->execute([$id]);
$f = $db->query("SELECT * FROM Facturas WHERE idReparacion = $id")->fetch();
$det = $db->query("SELECT d.*, x.nombre FROM Detalle_Reparacion d JOIN Refacciones x USING(idRefaccion) WHERE idReparacion = $id")->fetchAll();
$mano = $db->query("SELECT * FROM Mano_Obra WHERE idReparacion = $id")->fetchAll();
$colabs = $db->query("SELECT CONCAT(m.nombre,' ',m.apellidos) n, mr.funcion FROM Mecanicos_Reparacion mr JOIN Mecanicos m USING(idMecanico) WHERE mr.idReparacion = $id")->fetchAll();
$migas = ['Reparaciones' => 'reparaciones.php', "Hoja #$id" => "hoja.php?id=$id", 'Factura' => null];
$titulo = "Factura #$f[idFactura]"; $tema = 'verde';
require 'cabecera.php'; ?>
<section class="panel"><div class="recuadro-marco"><div class="recuadro-pantalla"><div class="factura">
    <h2 class="texto-header">Factura #<?= $f['idFactura'] ?></h2>
    <p>Fecha: <?= e($f['fecha']) ?><br>
       Cliente: <?= e("$r[nombre] $r[apellidos]") ?> · CURP <?= e($r['CURP']) ?><br>
       <?= e($r['direccion']) ?> · Tel. <?= e($r['telefono']) ?><br>
       Vehículo: <?= e("$r[placas] · $r[modelo] · $r[color]") ?> <br>Reparación #<?= $id ?> · Entrada: <?= e("$r[fechaEntrada] $r[horaEntrada]") ?><br>Mecánico responsable: <?= e($r['mecanico'] ?? 'Sin asignar') ?><?php foreach ($colabs as $c): ?><br>Colaborador: <?= e($c['n']) ?> (<?= e($c['funcion']) ?>)<?php endforeach; ?></p>
    <table><tr><th>Concepto</th><th class="num">Cant.</th><th class="num">P. unitario</th><th class="num">Importe</th></tr>
        <?php foreach ($det as $d): ?><tr><td><?= e($d['nombre']) ?></td><td class="num"><?= $d['cantidad'] ?></td><td class="num"><?= dinero($d['precioUnitario']) ?></td><td class="num"><?= dinero($d['importe']) ?></td></tr><?php endforeach; ?>
        <?php foreach ($mano as $m): ?><tr><td>Mano de obra: <?= e($m['descripcion']) ?></td><td class="num">1</td><td class="num"><?= dinero($m['costo']) ?></td><td class="num"><?= dinero($m['costo']) ?></td></tr><?php endforeach; ?>
        <tr><td colspan="3" class="num">Subtotal</td><td class="num"><?= dinero($f['subtotal']) ?></td></tr>
        <tr><td colspan="3" class="num">IVA 16 %</td><td class="num"><?= dinero($f['iva']) ?></td></tr>
        <tr><th colspan="3" class="num">Total</th><th class="num"><?= dinero($f['total']) ?></th></tr>
    </table>
    <button class="boton-header-diag noprint" onclick="window.print()"><span>Imprimir</span></button>
</div></div></div></section>
<?php require 'pie.php'; ?>
