<?php
include 'conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Medida de seguridad vital: no permitir que el admin se borre a sí mismo
    if ($id !== $_SESSION['id_usuario']) {
        $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id_usuario = :id");
        $stmt->execute([':id' => $id]);
    }
}

header("Location: usuarios.php");
exit();
?>