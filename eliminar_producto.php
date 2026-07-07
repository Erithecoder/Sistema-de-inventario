<?php
include 'conexion.php';

// Validación estricta: Solo admin puede eliminar
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Verificamos que se haya enviado un ID por la URL
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    
    try {
        $sql = "DELETE FROM productos WHERE id_producto = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':id' => $id]);
    } catch (PDOException $e) {
        die("Error al eliminar el producto: " . $e->getMessage());
    }
}

// Redirección inmediata al inventario tras eliminar
header("Location: index.php");
exit();
?>