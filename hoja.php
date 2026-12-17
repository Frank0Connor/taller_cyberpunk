<?php
require 'db.php'; exigir();
$id = (int)($_GET['id'] ?? 0);
$q = $db->prepare('SELECT r.*, v.modelo, v.color, v.CURP, (SELECT CONCAT(nombre," ",apellidos) FROM Clientes WHERE CURP = v.CURP) AS cliente, CONCAT(m.nombre," ",m.apellidos) AS mecanico FROM Reparaciones r JOIN Vehiculos v USING(placas) LEFT JOIN Mecanicos m USING(idMecanico) WHERE r.idReparacion = ?');
$q->execute([$id]); $rep = $q->fetch();
if (!$rep) { header('Location: reparaciones.php'); exit; }
$facturada = (bool)$db->query("SELECT 1 FROM Facturas WHERE idReparacion = $id")->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$facturada) {
    try {
        switch ($_POST['accion']) {
            case 'colab':
                $db->prepare('INSERT INTO Mecanicos_Reparacion VALUES (?,?,?)')->execute([(int)$_POST['mecanico'], $id, trim($_POST['funcion'])]);
                aviso('Colaborador agregado.'); break;
            case 'refaccion':   // el precio se toma del catálogo y se descuenta del inventario
                $cant = max(1, (int)$_POST['cantidad']);
                $db->beginTransaction();
                $s = $db->prepare('SELECT precio FROM Refacciones WHERE idRefaccion = ? AND estatus = 1');
                $s->execute([(int)$_POST['refaccion']]); $precio = $s->fetchColumn();
                $u = $db->prepare('UPDATE Refacciones SET existencias = existencias - ? WHERE idRefaccion = ? AND existencias >= ?');
                $u->execute([$cant, (int)$_POST['refaccion'], $cant]);
                if ($precio === false || !$u->rowCount()) { $db->rollBack(); aviso('Sin existencias suficientes.'); break; }
                $db->prepare('INSERT INTO Detalle_Reparacion(idReparacion,idRefaccion,cantidad,precioUnitario,importe) VALUES (?,?,?,?,?)')
                   ->execute([$id, (int)$_POST['refaccion'], $cant, $precio, $precio * $cant]);
                $db->commit(); aviso('Refacción anotada.'); break;
            case 'mano':
                $db->prepare('INSERT INTO Mano_Obra(idReparacion,descripcion,costo) VALUES (?,?,?)')->execute([$id, trim($_POST['descripcion']), max(0, (float)$_POST['costo'])]);
                aviso('Mano de obra anotada.'); break;
            case 'anotar':   // un solo botón guarda lo que esté llenado; lo vacío se ignora
                $db->beginTransaction(); $n = 0;
                $rf = (int)($_POST['refaccion'] ?? 0);              // 0 = Ninguno
                if ($rf) {
                    $cant = max(1, (int)$_POST['cantidad']);
                    $q = $db->prepare('SELECT precio FROM Refacciones WHERE idRefaccion = ? AND estatus = 1'); $q->execute([$rf]); $precio = $q->fetchColumn();
                    $u = $db->prepare('UPDATE Refacciones SET existencias = existencias - ? WHERE idRefaccion = ? AND existencias >= ?'); $u->execute([$cant, $rf, $cant]);
                    if ($precio === false || !$u->rowCount()) throw new RuntimeException('Sin existencias suficientes de esa refacción.');
                    $db->prepare('INSERT INTO Detalle_Reparacion(idReparacion,idRefaccion,cantidad,precioUnitario,importe) VALUES (?,?,?,?,?)')->execute([$id, $rf, $cant, $precio, $precio * $cant]); $n++;
                }
                $trabajo = trim($_POST['descripcion'] ?? ''); $costo = trim($_POST['costo'] ?? '');
                if ($trabajo !== '' || $costo !== '') {
                    if ($trabajo === '' || $costo === '' || (float)$costo < 0) throw new RuntimeException('Para la mano de obra indica el trabajo y su costo.');
                    $db->prepare('INSERT INTO Mano_Obra(idReparacion,descripcion,costo) VALUES (?,?,?)')->execute([$id, $trabajo, (float)$costo]); $n++;
                }
                $mc = (int)($_POST['mecanico'] ?? 0);
                if ($mc) {
                    if (trim($_POST['funcion'] ?? '') === '') throw new RuntimeException('Indica la función del colaborador.');
                    $db->prepare('INSERT INTO Mecanicos_Reparacion VALUES (?,?,?)')->execute([$mc, $id, trim($_POST['funcion'])]); $n++;
                }
                if (!$n) throw new RuntimeException('No hay nada que guardar.');
                $db->commit(); aviso("Hoja actualizada ($n anotación" . ($n > 1 ? 'es' : '') . ').'); break;
            case 'facturar':   // termina la reparación y pasa directo a la factura
                $db->prepare("UPDATE Reparaciones SET estatus = 'terminada' WHERE idReparacion = ?")->execute([$id]);
                header("Location: factura.php?id=$id"); exit;
            case 'estatus':
                if (in_array($_POST['estatus'], ['pendiente','en proceso','terminada'])) {
                    $db->prepare('UPDATE Reparaciones SET estatus = ? WHERE idReparacion = ?')->execute([$_POST['estatus'], $id]);
                    aviso('Estado actualizado.');
                } break;
        }
    } catch (PDOException $x) { if ($db->inTransaction()) $db->rollBack(); aviso('No se pudo guardar el cambio.'); } catch (RuntimeException $x) { if ($db->inTransaction()) $db->rollBack(); aviso($x->getMessage()); }
    header("Location: hoja.php?id=$id"); exit;
}
$col = $db->prepare('SELECT mr.funcion, CONCAT(m.nombre," ",m.apellidos) n FROM Mecanicos_Reparacion mr LEFT JOIN Mecanicos m USING(idMecanico) WHERE idReparacion = ?'); $col->execute([$id]);
$det = $db->prepare('SELECT d.*, f.nombre FROM Detalle_Reparacion d JOIN Refacciones f USING(idRefaccion) WHERE idReparacion = ?'); $det->execute([$id]);
$mano = $db->prepare('SELECT * FROM Mano_Obra WHERE idReparacion = ?'); $mano->execute([$id]);
$libres = $db->prepare('SELECT * FROM Mecanicos WHERE estatus = 1 AND idMecanico <> ? AND idMecanico NOT IN (SELECT idMecanico FROM Mecanicos_Reparacion WHERE idReparacion = ?)'); $libres->execute([$rep['idMecanico'] ?? 0, $id]);
$refs = $db->query('SELECT * FROM Refacciones WHERE estatus = 1 AND existencias > 0')->fetchAll();
$migas = ['Reparaciones' => 'reparaciones.php', "Hoja #$id" => null];
$titulo = "Hoja de reparación #$id"; $tema = 'verde';
require 'cabecera.php'; ?>
<section class="panel"><div class="recuadro-marco"><div class="recuadro-pantalla">
    <h2 class="texto-header">Hoja #<?= $id ?> · <?= e($rep['placas']) ?></h2>
    <p><?= e("$rep[modelo] $rep[color]") ?> · Responsable: <strong><?= e($rep['mecanico'] ?? 'Sin asignar') ?></strong> · <span class="estado"><?= e($rep['estatus']) ?></span></p>
    <p>Cliente: <a class="enlace" href="clientes.php?c=<?= urlencode($rep['CURP']) ?>#formulario"><?= e($rep['cliente']) ?></a> · <a class="enlace" href="reparaciones.php?placas=<?= urlencode($rep['placas']) ?>">Historial del vehículo</a></p>
    <p><?= e($rep['descripcion']) ?></p>
    <?php if ($facturada || $rep['estatus'] === 'terminada'): ?>
        <a class="boton-header-diag" href="factura.php?id=<?= $id ?>"><span><?= $facturada ? 'Ver factura' : 'Generar factura' ?></span></a>
    <?php else: ?>
        <form method="POST" style="display:inline"><input type="hidden" name="accion" value="facturar"><button class="boton-header-diag"><span>Terminar y facturar</span></button></form>
    <?php endif; ?>
</div></div></section>

<section class="panel"><div class="recuadro-marco"><div class="recuadro-pantalla">
    <h2 class="texto-header">Refacciones y mano de obra</h2>
    <table><tr><th>Refacción</th><th class="num">Cant.</th><th class="num">P. unitario</th><th class="num">Importe</th></tr>
        <?php foreach ($det as $d): ?><tr><td><?= e($d['nombre']) ?></td><td class="num"><?= $d['cantidad'] ?></td><td class="num"><?= dinero($d['precioUnitario']) ?></td><td class="num"><?= dinero($d['importe']) ?></td></tr><?php endforeach; ?>
    </table>
    <table><tr><th>Mano de obra</th><th class="num">Costo</th></tr>
        <?php foreach ($mano as $m): ?><tr><td><?= e($m['descripcion']) ?></td><td class="num"><?= dinero($m['costo']) ?></td></tr><?php endforeach; ?>
    </table>
    <table><tr><th>Colaborador</th><th>Función</th></tr>
        <?php foreach ($col as $c): ?><tr><td><?= e($c['n']) ?></td><td><?= e($c['funcion']) ?></td></tr><?php endforeach; ?>
    </table>
</div></div></section>

<?php if (!$facturada): ?>
<div class="divisor" aria-hidden="true"></div>
<section class="panel"><div class="recuadro-marco"><div class="recuadro-pantalla">
    <h2 class="texto-header">Anotar en la hoja</h2>
    <form method="POST">
        <input type="hidden" name="accion" value="anotar">
        <div class="fila-form">
            <label class="crece">Refacción
                <select name="refaccion"><option value="0">Ninguno</option>
                    <?php foreach ($refs as $f): ?><option value="<?= $f['idRefaccion'] ?>"><?= e("$f[nombre] — ".dinero($f['precio'])." ($f[existencias] disp.)") ?></option><?php endforeach; ?>
                </select></label>
            <label>Cantidad <input class="corto" type="number" name="cantidad" min="1" value="1"></label>
        </div>
        <div class="fila-form">
            <label class="crece">Trabajo realizado <input name="descripcion" maxlength="200"></label>
            <label>Costo (MXN) <input class="corto" type="number" name="costo" min="0" step="0.01"></label>
        </div>
        <div class="fila-form">
            <label class="crece">Mecánico colaborador
                <select name="mecanico"><option value="0">Ninguno</option>
                    <?php foreach ($libres as $m): ?><option value="<?= $m['idMecanico'] ?>"><?= e("$m[nombre] $m[apellidos]") ?></option><?php endforeach; ?>
                </select></label>
            <label class="medio">Función <input name="funcion" maxlength="100"></label>
        </div>
        <div class="fila-form fin"><button class="boton-header-diag"><span>Guardar en la hoja</span></button></div>
    </form>
    <form method="POST" class="fila-form">
        <input type="hidden" name="accion" value="estatus">
        <label class="crece">Estado de la reparación <select name="estatus"><?php foreach (['pendiente','en proceso','terminada'] as $st): ?><option <?= $st === $rep['estatus'] ? 'selected' : '' ?>><?= $st ?></option><?php endforeach; ?></select></label>
        <button class="boton-header-diag"><span>Actualizar estado</span></button>
    </form>
</div></div></section>
<?php endif; require 'pie.php'; ?>