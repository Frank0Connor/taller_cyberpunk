<?php
// Ejecutar UNA vez en el navegador tras importar taller.sql; después bórralo.
require 'db.php';
$db->prepare("UPDATE Usuarios SET password = ? WHERE usuario = 'admin'")->execute([password_hash('taller123', PASSWORD_DEFAULT)]);
echo 'Listo: usuario admin / contraseña taller123. Borra este archivo.';
