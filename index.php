<?php
require 'db.php';
$titulo = 'Inicio'; $tema = ''; 
require 'cabecera.php';
if ($u):
    $res = $db->query("SELECT estatus, COUNT(*) n FROM Reparaciones GROUP BY estatus")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
    <section class="panel"><div class="recuadro-marco"><div class="recuadro-pantalla">
        <h2 class="texto-header">Panel del taller</h2>
        <table>
            <tr><th>Estado</th><th class="num">Reparaciones</th></tr>
            <?php foreach (['pendiente','en proceso','terminada'] as $st): ?>
                <tr><td><a class="enlace" href="reparaciones.php?estado=<?= urlencode($st) ?>"><span class="estado"><?= e($st) ?></span></a></td><td class="num"><?= (int)($res[$st] ?? 0) ?></td></tr>
            <?php endforeach; ?>
        </table>
        <p>Registra clientes y vehículos, da ingreso a una reparación, asigna mecánicos y genera la factura.</p>
    </div></div></section>
<?php else: ?>
    <section class="recuadro recuadro--uno">
        <div class="barra-neon barra-neon--recuadro" aria-hidden="true"></div>
        <div class="recuadro-marco"><div class="recuadro-pantalla">
            <h2 class="recuadro-titulo texto-header">Sobre nosotros</h2>
            <p class="recuadro-texto">Somos un negocio dedicado a la reparación y mantenimiento automotriz. Trabajamos con compromiso, responsabilidad y atención personalizada para ofrecerte un servicio honesto, eficiente y seguro.</p>
        </div></div>
    </section>
    <section class="recuadro recuadro--dos">
        <div class="barra-neon barra-neon--recuadro" aria-hidden="true"></div>
        <div class="recuadro-marco"><div class="recuadro-pantalla">
            <h2 class="recuadro-titulo texto-header">Nuestros servicios</h2>
            <p class="recuadro-texto">Diagnóstico, mantenimiento y reparación automotriz, desde cambios de aceite y revisión de frenos hasta reparaciones mecánicas generales.</p>
            <div class="recuadro-accion"><a class="boton-header-diag" href="registro.php"><span>Agendar consulta</span></a></div>
        </div></div>
    </section>
<?php endif; require 'pie.php'; ?>
