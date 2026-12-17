<?php
// Conexión PDO y utilidades compartidas por todas las páginas
session_start();
$db = new PDO('mysql:host=localhost;dbname=taller;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function dinero($n) { return '$' . number_format((float)$n, 2) . ' MXN'; }
function exigir() { if (empty($_SESSION['u'])) { header('Location: index.php'); exit; } }
function aviso($m = null) {              // con texto lo guarda; sin texto lo entrega una sola vez
    if ($m !== null) { $_SESSION['aviso'] = $m; return; }
    $a = $_SESSION['aviso'] ?? ''; unset($_SESSION['aviso']); return $a;
}
