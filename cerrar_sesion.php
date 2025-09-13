<?php
session_start();
session_destroy();
header("Location: index.html"); // Redirige después de cerrar sesión
exit();
?>