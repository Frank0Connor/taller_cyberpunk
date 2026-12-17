<?php
require 'db.php'; exigir();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = array_map('trim', $_POST); $id = (int)($p['id'] ?? 0);
    try {
        if ($p['accion'] === 'estatus') {            // activar / desactivar (no se borra: hay historial)
            $db->prepare('UPDATE Mecanicos SET estatus = 1 - estatus WHERE idMecanico = ?')->execute([$id]);
            aviso('Estatus actualizado.');
        } else {
            $d = [$p['nombre'], $p['apellidos'], $p['telefono'], $p['especialidad']];
            if ($id) { $db->prepare('UPDATE Mecanicos SET nombre=?,apellidos=?,telefono=?,especialidad=? WHERE idMecanico=?')->execute([...$d, $id]); aviso('Mecánico actualizado.'); }
            else { $db->prepare('INSERT INTO Mecanicos(nombre,apellidos,telefono,especialidad) VALUES (?,?,?,?)')->execute($d); aviso('Mecánico registrado.'); }
        }
    } catch (PDOException $x) { aviso('No se pudo guardar el mecánico.'); }
    header('Location: mecanicos.php'); exit;
}
$ed = ['idMecanico' => 0, 'nombre' => '', 'apellidos' => '', 'telefono' => '', 'especialidad' => ''];
if (isset($_GET['id'])) { $s = $db->prepare('SELECT * FROM Mecanicos WHERE idMecanico = ?'); $s->execute([(int)$_GET['id']]); $ed = $s->fetch() ?: $ed; }
$lista = $db->query('SELECT * FROM Mecanicos ORDER BY estatus DESC, apellidos')->fetchAll();
$titulo = 'Mecánicos'; $tema = 'azul';
require 'cabecera.php'; ?>
<section class="panel"><div class="recuadro-marco"><div class="recuadro-pantalla">
    <h2 class="texto-header">Mecánicos</h2>
    <table><tr><th>Nombre</th><th>Teléfono</th><th>Especialidad</th><th>Estado</th><th></th></tr>
    <?php foreach ($lista as $m): ?>
        <tr><td><?= e("$m[nombre] $m[apellidos]") ?></td><td><?= e($m['telefono']) ?></td><td><?= e($m['especialidad']) ?></td>
            <td><span class="estado"><?= $m['estatus'] ? 'activo' : 'inactivo' ?></span></td>
            <td><a class="boton-header-diag" href="mecanicos.php?id=<?= $m['idMecanico'] ?>#formulario"><span>Editar</span></a>
                <a class="boton-header-diag" href="reparaciones.php?mec=<?= $m['idMecanico'] ?>"><span>Reparaciones</span></a>
                <form method="POST" style="display:inline"><input type="hidden" name="accion" value="estatus"><input type="hidden" name="id" value="<?= $m['idMecanico'] ?>">
                    <button class="boton-header-diag"><span><?= $m['estatus'] ? 'Desactivar' : 'Activar' ?></span></button></form></td></tr>
    <?php endforeach; ?></table>
</div></div></section>
<div class="divisor" aria-hidden="true"></div>
<section class="panel" id="formulario"><div class="recuadro-marco"><div class="recuadro-pantalla">
    <h2 class="texto-header"><?= $ed['idMecanico'] ? 'Editar mecánico' : 'Nuevo mecánico' ?></h2>
    <form method="POST">
        <input type="hidden" name="accion" value="guardar"><input type="hidden" name="id" value="<?= $ed['idMecanico'] ?>">
        <div class="rejilla">
            <label>Nombre <input name="nombre" required maxlength="50" value="<?= e($ed['nombre']) ?>"></label>
            <label>Apellidos <input name="apellidos" required maxlength="100" value="<?= e($ed['apellidos']) ?>"></label>
            <label>Teléfono <input name="telefono" required maxlength="15" pattern="[0-9+ ]{8,15}" value="<?= e($ed['telefono']) ?>"></label>
            <label>Especialidad <input name="especialidad" required maxlength="100" value="<?= e($ed['especialidad']) ?>"></label>
        </div>
        <button class="boton-header-diag" type="submit"><span>Guardar</span></button>
        <?php if ($ed['idMecanico']): ?><a class="boton-header-diag" href="mecanicos.php"><span>Cancelar</span></a><?php endif; ?>
    </form>
</div></div></section>
<?php require 'pie.php'; ?>
