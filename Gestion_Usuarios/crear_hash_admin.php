<?php

$hash = password_hash("admin123", PASSWORD_DEFAULT);
echo "Copia este hash y úsalo en phpMyAdmin:<br><br>";
echo htmlspecialchars($hash);
echo "<br><br>En phpMyAdmin ejecuta:<br>";
echo "INSERT INTO usuarios (login, nombre_completo, password, tipo) VALUES ('admin', 'Administrador', '" . htmlspecialchars($hash) . "', 'admin');";
?>
