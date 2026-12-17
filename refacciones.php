<?php
require 'db.php'; exigir();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = array_map('trim', $_POST); $id = (int)($p['id'] ?? 0);
    try {
        if ($p['accion'] === 'estatus') {
            $db->prepare('UPDATE Refacciones SET estatus = 1 - estatus WHERE idRefaccion = ?')->execute([$id]);
            aviso('Estatus actualizado.');
        } else {   // cambiar el precio no altera reparaciones ya anotadas (guardan su precioUnitario)
            $d = [$p['nombre'], $p['descripcion'], max(0, (float)$p['precio']), max(0, (int)$p['existencias'])];
            if ($id) { $db->prepare('UPDATE Refacciones SET nombre=?,descripcion=?,precio=?,existencias=? WHERE idRefaccion=?')->execute([...$d, $id]); aviso('Refacción actualizada.'); }
            else { $db->prepare('INSERT INTO Refacciones(nombre,descripcion,precio,existencias) VALUES (?,?,?,?)')->execute($d); aviso('Refacción registrada.'); }
        }
    } catch (PDOException $x) { aviso('No se pudo guardar la refacción.'); }
    header('Location: refacciones.php'); exit;
}
$ed = ['idRefaccion' => 0, 'nombre' => '', 'descripcion' => '', 'precio' => '', 'existencias' => ''];
if (isset($_GET['id'])) { $s = $db->prepare('SELECT * FROM Refacciones WHERE idRefaccion = ?'); $s->execute([(int)$_GET['id']]); $ed = $s->fetch() ?: $ed; }
$lista = $db->query('SELECT * FROM Refacciones ORDER BY estatus DESC, nombre')->fetchAll();
$titulo = 'Refacciones'; $tema = 'rojo';
require 'cabecera.php'; ?>
<section class="panel"><div class="recuadro-marco"><div class="recuadro-pantalla">
    <h2 class="texto-header"><?= $ed['idRefaccion'] ? 'Editar refacción' : 'Nueva refacción' ?></h2>
    <form method="POST">
        <input type="hidden" name="accion" value="guardar"><input type="hidden" name="id" value="<?= $ed['idRefaccion'] ?>">
        <div class="rejilla">
            <label>Nombre <input name="nombre" required maxlength="100" value="<?= e($ed['nombre']) ?>"></label>
            <label>Descripción <input name="descripcion" maxlength="200" value="<?= e($ed['descripcion']) ?>"></label>
            <label>Precio (MXN) <input type="number" name="precio" min="0" step="0.01" required value="<?= e($ed['precio']) ?>"></label>
            <label>Existencias <input type="number" name="existencias" min="0" required value="<?= e($ed['existencias']) ?>"></label>
        </div>
        <button class="boton-header-diag" type="submit"><span>Guardar</span></button>
        <?php if ($ed['idRefaccion']): ?><a class="boton-header-diag" href="refacciones.php"><span>Cancelar</span></a><?php endif; ?>
    </form>
</div></div></section>
<div class="divisor" aria-hidden="true"></div>
<section class="panel"><div class="recuadro-marco"><div class="recuadro-pantalla">
    <h2 class="texto-header">Catálogo</h2>
    <table><tr><th>Refacción</th><th class="num">Precio</th><th class="num">Existencias</th><th>Estado</th><th></th></tr>
    <?php foreach ($lista as $f): ?>
        <tr><td><?= e($f['nombre']) ?></td><td class="num"><?= dinero($f['precio']) ?></td><td class="num"><?= $f['existencias'] ?></td>
            <td><span class="estado"><?= $f['estatus'] ? 'disponible' : 'inactiva' ?></span></td>
            <td><a class="boton-header-diag" href="refacciones.php?id=<?= $f['idRefaccion'] ?>"><span>Editar</span></a>
                <form method="POST" style="display:inline"><input type="hidden" name="accion" value="estatus"><input type="hidden" name="id" value="<?= $f['idRefaccion'] ?>">
                    <button class="boton-header-diag"><span><?= $f['estatus'] ? 'Desactivar' : 'Activar' ?></span></button></form></td></tr>
    <?php endforeach; ?></table>
</div></div></section>
<?php require 'pie.php'; ?>
