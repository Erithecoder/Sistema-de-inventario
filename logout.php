<?php
// Iniciamos la sesión para poder destruirla
session_start();
// Destruimos todas las variables de sesión
session_destroy();
// Redirigimos al usuario de vuelta al login
header("Location: login.php");
exit();
?>