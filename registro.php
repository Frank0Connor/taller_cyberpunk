<?php
// Pantalla pública: el cliente se registra a sí mismo y a su vehículo, y deja la solicitud de ingreso.
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = array_map('trim', $_POST);
    $curp = strtoupper($p['curp']); $placas = strtoupper($p['placas']);
    if (!preg_match('/^[A-Z0-9]{18}$/', $curp) || !preg_match('/^[A-Z0-9\- ]{5,10}$/', $placas)) {
        aviso('Revisa la CURP (18 caracteres) y las placas.');
    } else try {
        $db->beginTransaction();
        $s = $db->prepare('SELECT CURP FROM Vehiculos WHERE placas = ?'); $s->execute([$placas]); $actual = $s->fetchColumn();
        if ($actual !== false && $actual !== $curp) {
            $db->rollBack(); aviso('Esas placas ya están registradas a nombre de otro cliente.');
        } else {   // un cliente que ya existe no se sobrescribe desde una página pública
            $db->prepare('INSERT IGNORE INTO Clientes VALUES (?,?,?,?,?)')->execute([$curp, $p['nombre'], $p['apellidos'], $p['direccion'], $p['telefono']]);
            $db->prepare('INSERT IGNORE INTO Vehiculos VALUES (?,?,?,?)')->execute([$placas, $p['modelo'], $p['color'], $curp]);
            $db->prepare("INSERT INTO Reparaciones(placas,fechaEntrada,horaEntrada,descripcion,idMecanico,estatus) VALUES (?,CURDATE(),CURTIME(),?,NULL,'pendiente')")
               ->execute([$placas, $p['descripcion']]);
            $folio = $db->lastInsertId(); $db->commit();
            aviso("Registro recibido. Tu folio de ingreso es #$folio; en el taller se te asignará un mecánico.");
        }
    } catch (PDOException $x) { if ($db->inTransaction()) $db->rollBack(); aviso('No se pudo completar el registro.'); }
    header('Location: registro.php'); exit;
}
$titulo = 'Registro de ingreso'; $tema = 'azul';
require 'cabecera.php'; ?>
<section class="panel"><div class="recuadro-marco"><div class="recuadro-pantalla">
    <h2 class="texto-header">Registra tu ingreso</h2>
    <form method="POST">
        <h3>Tus datos</h3>
        <div class="rejilla">
            <label>CURP <input name="curp" required minlength="18" maxlength="18"></label>
            <label>Nombre <input name="nombre" required maxlength="50"></label>
            <label>Apellidos <input name="apellidos" required maxlength="100"></label>
            <label>Dirección <input name="direccion" required maxlength="200"></label>
            <label>Teléfono <input name="telefono" required maxlength="15" pattern="[0-9+ ]{8,15}"></label>
        </div>
        <h3>Tu vehículo</h3>
        <div class="rejilla">
            <label>Placas <input name="placas" required maxlength="10" pattern="[A-Za-z0-9\- ]{5,10}"></label>
            <label>Modelo <input name="modelo" required maxlength="100"></label>
            <label>Color <input name="color" required maxlength="30"></label>
        </div>
        <label>¿Qué problema presenta? <textarea name="descripcion" rows="3" required></textarea></label><br>
        <button class="boton-header-diag" type="submit"><span>Enviar registro</span></button>
    </form>
    <p>Horario: lunes a sábado, 9:00 a 18:00. La fecha y hora de entrada se registran al enviar.</p>
</div></div></section>
<?php require 'pie.php'; ?>
