<?php
require 'db.php'; exigir();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = array_map('trim', $_POST);
    try {
        if ($p['accion'] === 'cliente') {
            $db->prepare('INSERT INTO Clientes VALUES (?,?,?,?,?)' . (!empty($p['editar']) ? ' ON DUPLICATE KEY UPDATE nombre=VALUES(nombre),apellidos=VALUES(apellidos),direccion=VALUES(direccion),telefono=VALUES(telefono)' : ''))
               ->execute([strtoupper($p['curp']), $p['nombre'], $p['apellidos'], $p['direccion'], $p['telefono']]);
            aviso('Cliente guardado.');
        } else {
            $db->prepare('INSERT INTO Vehiculos VALUES (?,?,?,?)' . (!empty($p['editar']) ? ' ON DUPLICATE KEY UPDATE modelo=VALUES(modelo),color=VALUES(color),CURP=VALUES(CURP)' : ''))
               ->execute([strtoupper($p['placas']), $p['modelo'], $p['color'], $p['curp']]);
            aviso('Vehículo guardado.');
        }
    } catch (PDOException $x) { aviso('No se guardó: el registro ya existe o falta el cliente.'); }
    header('Location: clientes.php'); exit;
}
$clientes = $db->query('SELECT * FROM Clientes ORDER BY apellidos')->fetchAll();
$vehiculos = $db->query('SELECT v.*, CONCAT(c.nombre," ",c.apellidos) AS dueno FROM Vehiculos v JOIN Clientes c USING(CURP) ORDER BY v.placas')->fetchAll();
$ec = ['CURP'=>'','nombre'=>'','apellidos'=>'','direccion'=>'','telefono'=>''];
$ev = ['placas'=>'','modelo'=>'','color'=>'','CURP'=>''];
if (isset($_GET['c'])) { $s = $db->prepare('SELECT * FROM Clientes WHERE CURP = ?'); $s->execute([$_GET['c']]); $ec = $s->fetch() ?: $ec; }
if (isset($_GET['v'])) { $s = $db->prepare('SELECT * FROM Vehiculos WHERE placas = ?'); $s->execute([$_GET['v']]); $ev = $s->fetch() ?: $ev; }
$titulo = 'Clientes y vehículos'; $tema = 'azul';
require 'cabecera.php'; ?>
<section class="panel"><div class="recuadro-marco"><div class="recuadro-pantalla">
    <h2 class="texto-header">Clientes</h2>
    <table><tr><th>CURP</th><th>Cliente</th><th>Teléfono</th><th></th></tr>
    <?php foreach ($clientes as $c): ?>
        <tr><td><?= e($c['CURP']) ?></td><td><?= e($c['nombre'].' '.$c['apellidos']) ?></td><td><?= e($c['telefono']) ?></td>
            <td><a class="boton-header-diag" href="clientes.php?c=<?= urlencode($c['CURP']) ?>#formulario"><span>Editar cliente</span></a>
                <a class="boton-header-diag" href="reparaciones.php?curp=<?= urlencode($c['CURP']) ?>"><span>Historial</span></a></td></tr>
    <?php endforeach; ?></table>
    <h2 class="texto-header">Vehículos</h2>
    <table><tr><th>Placas</th><th>Modelo</th><th>Color</th><th>Propietario</th><th></th></tr>
    <?php foreach ($vehiculos as $v): ?>
        <tr><td><?= e($v['placas']) ?></td><td><?= e($v['modelo']) ?></td><td><?= e($v['color']) ?></td>
            <td><a class="enlace" href="clientes.php?c=<?= urlencode($v['CURP']) ?>#formulario"><?= e($v['dueno']) ?></a></td>
            <td><a class="boton-header-diag" href="clientes.php?v=<?= urlencode($v['placas']) ?>#vehiculo"><span>Editar vehículo</span></a>
                <a class="boton-header-diag" href="reparaciones.php?nuevo=<?= urlencode($v['placas']) ?>#formulario"><span>Ingresar al taller</span></a>
                <a class="boton-header-diag" href="reparaciones.php?placas=<?= urlencode($v['placas']) ?>"><span>Historial</span></a></td></tr>
    <?php endforeach; ?></table>
</div></div></section>
<div class="divisor" aria-hidden="true"></div>
<section class="panel" id="formulario"><div class="recuadro-marco"><div class="recuadro-pantalla">
    <h2 class="texto-header"><?= $ec['CURP'] ? 'Editar cliente' : 'Nuevo cliente' ?></h2>
    <form method="POST">
        <input type="hidden" name="accion" value="cliente"><input type="hidden" name="editar" value="<?= $ec['CURP'] ? 1 : 0 ?>">
        <div class="rejilla">
            <label>CURP <input name="curp" required minlength="18" maxlength="18" value="<?= e($ec['CURP']) ?>" <?= $ec['CURP'] ? 'readonly' : '' ?>></label>
            <label>Nombre <input name="nombre" required maxlength="50" value="<?= e($ec['nombre']) ?>"></label>
            <label>Apellidos <input name="apellidos" required maxlength="100" value="<?= e($ec['apellidos']) ?>"></label>
            <label>Dirección <input name="direccion" required maxlength="200" value="<?= e($ec['direccion']) ?>"></label>
            <label>Teléfono <input name="telefono" required maxlength="15" pattern="[0-9+ ]{8,15}" value="<?= e($ec['telefono']) ?>"></label>
        </div>
        <button class="boton-header-diag" type="submit"><span>Guardar cliente</span></button>
        <?php if ($ec['CURP']): ?><a class="boton-header-diag" href="clientes.php"><span>Cancelar</span></a><?php endif; ?>
    </form>
</div></div></section>

<section class="panel" id="vehiculo"><div class="recuadro-marco"><div class="recuadro-pantalla">
    <h2 class="texto-header"><?= $ev['placas'] ? 'Editar vehículo' : 'Nuevo vehículo' ?></h2>
    <form method="POST">
        <input type="hidden" name="accion" value="vehiculo"><input type="hidden" name="editar" value="<?= $ev['placas'] ? 1 : 0 ?>">
        <div class="rejilla">
            <label>Placas <input name="placas" required maxlength="10" pattern="[A-Za-z0-9\- ]{5,10}" value="<?= e($ev['placas']) ?>" <?= $ev['placas'] ? 'readonly' : '' ?>></label>
            <label>Modelo <input name="modelo" required maxlength="100" value="<?= e($ev['modelo']) ?>"></label>
            <label>Color <input name="color" required maxlength="30" value="<?= e($ev['color']) ?>"></label>
            <label>Propietario
                <select name="curp" required>
                    <option value="">Selecciona…</option>
                    <?php foreach ($clientes as $c): ?><option value="<?= e($c['CURP']) ?>" <?= $c['CURP'] === $ev['CURP'] ? 'selected' : '' ?>><?= e($c['nombre'].' '.$c['apellidos']) ?></option><?php endforeach; ?>
                </select></label>
        </div>
        <button class="boton-header-diag" type="submit"><span>Guardar vehículo</span></button>
        <?php if ($ev['placas']): ?><a class="boton-header-diag" href="clientes.php"><span>Cancelar</span></a><?php endif; ?>
    </form>
</div></div></section>

<?php require 'pie.php'; ?>
