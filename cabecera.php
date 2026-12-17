<?php
// Uso: definir $titulo y $tema (azul | verde | rojo) y luego require 'cabecera.php';
require_once 'db.php';
$u = $_SESSION['u'] ?? null;
$aqui = basename($_SERVER['PHP_SELF']);
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> · Sora Reparaciones</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
    <link rel="stylesheet" href="animaciones.css?v=<?= filemtime(__DIR__ . '/animaciones.css') ?>">
    <link rel="stylesheet" href="panel.css?v=<?= filemtime(__DIR__ . '/panel.css') ?>">
</head>
<body data-tema="<?= e($tema ?? '') ?>">
    <div class="fondo-cuadros" id="fondo-cuadros" aria-hidden="true"></div>
    <div class="barra-neon barra-neon--izq barra-neon--1" aria-hidden="true"></div>

    <header>
        <a href="index.php" class="titulo-neon texto-header" style="text-decoration: none;"><span>Sora Reparaciones</span></a>
        <div class="barra-diagonal">
            <div class="grupo-botones">
                <a class="boton-header-diag" href="registro.php"><span>Consultas</span></a>
                <?php if ($u): ?>
                    <div class="usuario-caja">
                        <span class="icono-usuario"><!-- Aquí tu ícono: background-image en .icono-usuario --></span>
                        <span><?= e($u['nombre']) ?></span>
                        <a href="logout.php">Salir</a>
                    </div>
                <?php else: ?>
                    <button class="boton-header-diag" onclick="document.getElementById('dlg-login').showModal()"><span>Iniciar sesión</span></button>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <?php if (!$u): ?>
    <dialog id="dlg-login">
        <form method="POST" action="login.php">
            <h2 class="texto-header">Iniciar sesión</h2>
            <input type="hidden" name="redir" value="<?= e($aqui) ?>">
            <label>Usuario <input name="usuario" required autofocus></label>
            <label>Contraseña <input type="password" name="password" required></label>
            <div class="acciones">
                <button class="boton-header-diag" type="submit"><span>Entrar</span></button>
                <button class="boton-header-diag" type="button" onclick="this.closest('dialog').close()"><span>Cancelar</span></button>
            </div>
        </form>
    </dialog>
    <?php endif; ?>

    <main>
        <div class="contenedor-lateral"><div class="pista-animada" id="pista"><div class="bloque-texto" style="font-size: 160px;">ソラ修理工房•</div></div></div>
        <div class="contenedor-lateral-2"><div class="pista-animada-2" id="pista-naranja"><div class="bloque-texto-naranja">あなたの車、あなたの未来 •</div></div></div>
        <div class="contenedor-rayitas rayitas-a" aria-hidden="true"><div class="pista-rayitas" data-patron="90,34,150,22,60" data-separacion="18" data-velocidad="70"></div></div>
        <div class="contenedor-rayitas rayitas-b" aria-hidden="true"><div class="pista-rayitas" data-patron="60,120,40,100" data-separacion="22" data-velocidad="45"></div></div>

        <div class="escena">
        <?php if ($u): ?>
            <?php
            $seccion = ['hoja.php' => 'reparaciones.php', 'factura.php' => 'reparaciones.php'][$aqui] ?? $aqui;
            $enlaces = ['clientes.php' => 'Clientes y vehículos', 'reparaciones.php' => 'Reparaciones', 'mecanicos.php' => 'Mecánicos', 'refacciones.php' => 'Refacciones'];
            ?>
            <nav class="menu"><?php foreach ($enlaces as $href => $txt): ?>
                <a class="boton-header-diag<?= $href === $seccion ? ' activo' : '' ?>" href="<?= $href ?>"><span><?= $txt ?></span></a>
            <?php endforeach; ?></nav>
        <?php endif; ?>
        <?php if (!empty($migas)): $urls = array_filter($migas); ?>
        <div class="migas-fila">
            <nav class="migas"><?php foreach ($migas as $t => $url): ?><?= $url ? '<a class="enlace" href="' . e($url) . '">' . e($t) . '</a> › ' : '<strong>' . e($t) . '</strong>' ?><?php endforeach; ?></nav>
            <a class="boton-volver" href="<?= e(end($urls)) ?>"><span>← Volver</span></a>   <!-- vuelve al nivel anterior -->
        </div>
        <?php endif; ?>
        <?php if ($a = aviso()): ?><p class="aviso"><?= e($a) ?></p><?php endif; ?>