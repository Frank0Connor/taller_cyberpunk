<?php
require 'db.php'; exigir();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'asignar') {   // asignar mecánico a un ingreso del cliente
    $db->prepare('UPDATE Reparaciones SET idMecanico = ? WHERE idReparacion = ? AND idMecanico IS NULL')->execute([(int)$_POST['mecanico'], (int)$_POST['id']]);
    aviso('Mecánico asignado.'); header('Location: reparaciones.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {   // la fecha y hora de entrada las pone el servidor
        $db->prepare("INSERT INTO Reparaciones(placas,fechaEntrada,horaEntrada,descripcion,idMecanico,estatus) VALUES (?,CURDATE(),CURTIME(),?,?,'pendiente')")
           ->execute([$_POST['placas'], trim($_POST['descripcion']), (int)$_POST['mecanico']]);
        aviso('Ingreso registrado y mecánico asignado.');
    } catch (PDOException $x) { aviso('No se pudo registrar el ingreso.'); }
    header('Location: reparaciones.php'); exit;
}
$vehiculos = $db->query('SELECT v.placas, v.modelo, c.nombre, c.apellidos FROM Vehiculos v JOIN Clientes c USING(CURP) ORDER BY v.placas')->fetchAll();
$mecanicos = $db->query('SELECT * FROM Mecanicos WHERE estatus = 1')->fetchAll();
$w = []; $par = [];    // filtros que llegan desde otras secciones
foreach (['placas' => 'r.placas', 'mec' => 'r.idMecanico', 'curp' => 'v.CURP', 'estado' => 'r.estatus'] as $k => $col)
    if (!empty($_GET[$k])) { $w[] = "$col = ?"; $par[] = $_GET[$k]; }
$q = $db->prepare('SELECT r.*, v.modelo, v.CURP, CONCAT(c.nombre," ",c.apellidos) AS cliente, CONCAT(m.nombre," ",m.apellidos) AS mecanico,
    (SELECT idFactura FROM Facturas WHERE idReparacion = r.idReparacion) AS factura
    FROM Reparaciones r JOIN Vehiculos v USING(placas) JOIN Clientes c USING(CURP) LEFT JOIN Mecanicos m USING(idMecanico)'
    . ($w ? ' WHERE ' . implode(' AND ', $w) : '') . ' ORDER BY r.idReparacion DESC');
$q->execute($par); $lista = $q->fetchAll();
$titulo = 'Reparaciones'; $tema = 'rojo';
require 'cabecera.php'; ?>
<section class="panel"><div class="recuadro-marco"><div class="recuadro-pantalla">
    <h2 class="texto-header">Reparaciones</h2>
    <?php if ($w): ?><p>Lista filtrada · <a class="enlace" href="reparaciones.php">Quitar filtro ✕</a></p><?php endif; ?>
    <table>
        <tr><th>#</th><th>Vehículo</th><th>Entrada</th><th>Mecánico</th><th>Estado</th><th></th></tr>
        <?php foreach ($lista as $r): ?>
            <tr><td><?= $r['idReparacion'] ?></td><td><?= e("$r[placas] · $r[modelo]") ?><br><a class="enlace" href="clientes.php?c=<?= urlencode($r['CURP']) ?>#formulario"><?= e($r['cliente']) ?></a></td><td><?= e("$r[fechaEntrada] $r[horaEntrada]") ?></td>
                <td><?php if ($r['idMecanico']): ?><a class="enlace" href="reparaciones.php?mec=<?= $r['idMecanico'] ?>"><?= e($r['mecanico']) ?></a><?php else: ?>
                <form method="POST" style="display:flex;gap:6px"><input type="hidden" name="accion" value="asignar"><input type="hidden" name="id" value="<?= $r['idReparacion'] ?>">
                    <select name="mecanico" required><?php foreach ($mecanicos as $m): ?><option value="<?= $m['idMecanico'] ?>"><?= e("$m[nombre] $m[apellidos]") ?></option><?php endforeach; ?></select>
                    <button class="boton-header-diag"><span>Asignar</span></button></form><?php endif; ?></td><td><span class="estado"><?= e($r['estatus']) ?></span></td>
                <td><a class="boton-header-diag" href="hoja.php?id=<?= $r['idReparacion'] ?>"><span>Hoja</span></a>
                <?php if ($r['factura']): ?><a class="boton-header-diag" href="factura.php?id=<?= $r['idReparacion'] ?>"><span>Factura</span></a><?php endif; ?></td></tr>
        <?php endforeach; ?>
    </table>
</div></div></section>
<div class="divisor" aria-hidden="true"></div>
<section class="panel" id="formulario"><div class="recuadro-marco"><div class="recuadro-pantalla">
    <h2 class="texto-header">Nuevo ingreso</h2>
    <form method="POST">
        <div class="rejilla">
            <label>Vehículo
                <select name="placas" required><option value="">Selecciona…</option>
                    <?php foreach ($vehiculos as $v): ?><option value="<?= e($v['placas']) ?>" <?= ($_GET['nuevo'] ?? '') === $v['placas'] ? 'selected' : '' ?>><?= e("$v[placas] · $v[modelo] · $v[nombre] $v[apellidos]") ?></option><?php endforeach; ?>
                </select></label>
            <label>Mecánico responsable
                <select name="mecanico" required><option value="">Selecciona…</option>
                    <?php foreach ($mecanicos as $m): ?><option value="<?= $m['idMecanico'] ?>"><?= e("$m[nombre] $m[apellidos] ($m[especialidad])") ?></option><?php endforeach; ?>
                </select></label>
        </div>
        <label>Problema o trabajo solicitado <textarea name="descripcion" rows="3" required></textarea></label><br>
        <button class="boton-header-diag" type="submit"><span>Registrar ingreso</span></button>
    </form>
</div></div></section>

<?php require 'pie.php'; ?>
