<?php
$_SESSION = [];
session_destroy();
header('Location: index.php?pagina=inicio');
exit;
