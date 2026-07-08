<?php
// CONTROL DE SESIONES: Iniciamos la sesión aquí. Como este archivo se incluirá 
// al principio de casi todas las páginas, nos aseguramos de que las variables 
// de sesión estén disponibles de inmediato en todo el sistema.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CONFIGURACIÓN DE LA BASE DE DATOS
$host = "localhost";
$db_name = "sombrilla_totoro";
$username = "root"; // Usuario por defecto en XAMPP
$password = "";     // Contraseña por defecto vacía en XAMPP

try {
    // EFICACIA Y SEGURIDAD: Creamos la conexión usando PDO. 
    // Especificamos la codificación UTF-8 para evitar problemas con eñes o acentos en los productos.
    $conexion = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    
    // Configuramos PDO para que lance excepciones en caso de errores de SQL.
    // Esto es vital durante el desarrollo para saber exactamente qué falla.
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $error) {
    // Si la conexión falla, detenemos la ejecución y mostramos un mensaje limpio.
    die("Error de conexión a la base de datos: " . $error->getMessage());
}
?>
