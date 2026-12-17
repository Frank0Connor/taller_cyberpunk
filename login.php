<?php
require 'db.php';
$destino = in_array($_POST['redir'] ?? '', ['index.php','clientes.php','reparaciones.php']) ? $_POST['redir'] : 'index.php';
$s = $db->prepare('SELECT * FROM Usuarios WHERE usuario = ? AND estatus = 1');
$s->execute([trim($_POST['usuario'] ?? '')]);
$u = $s->fetch();
$ok = $u && password_verify($_POST['password'] ?? '', $u['password']);
// Primer acceso: la cuenta de ejemplo trae 'PENDIENTE'; entrar con taller123 guarda el hash real
if ($u && !$ok && $u['password'] === 'PENDIENTE' && ($_POST['password'] ?? '') === 'taller123') {
    $db->prepare('UPDATE Usuarios SET password = ? WHERE idUsuario = ?')->execute([password_hash('taller123', PASSWORD_DEFAULT), $u['idUsuario']]);
    $ok = true;
}
if ($ok) {
    session_regenerate_id(true);
    $_SESSION['u'] = ['id' => $u['idUsuario'], 'nombre' => $u['nombre'], 'rol' => $u['rol']];
} else {
    aviso('Usuario o contraseña incorrectos.');
}
header("Location: $destino");
