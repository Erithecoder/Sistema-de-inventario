<?php
include 'conexion.php';

// Validación de seguridad: Solo el admin puede estar aquí
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$error = "";

// Procesamiento del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $cantidad = (int) $_POST['cantidad'];
    $precio = (float) $_POST['precio'];

    if (!empty($nombre) && $cantidad >= 0 && $precio >= 0) {
        try {
            $sql = "INSERT INTO productos (nombre, descripcion, cantidad, precio) VALUES (:nombre, :descripcion, :cantidad, :precio)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':descripcion' => $descripcion,
                ':cantidad' => $cantidad,
                ':precio' => $precio
            ]);
            
            // Si todo sale bien, volvems al inicio
            header("Location: index.php");
            exit();
        } catch (PDOException $e) {
            $error = "Error al guardar el producto: " . $e->getMessage();
        }
    } else {
        $error = "Por favor, ingresa datos válidos. Cantidad y precio no pueden ser negativos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Producto - La Sombrilla de Totoro</title>
    <link rel="stylesheet" href="estilos.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>

<nav class="navbar">
    <a class="navbar-brand" href="index.php">
        <img src="logo.png" alt="Logo Totoro">
        <span>⬅ Volver al Inventario</span>
    </a>
</nav>

<div class="container form-container">
    <div class="card">
        <h2 class="text-center text-verde-bosque mb-20">Agregar Nuevo Producto</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert-error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="crear_producto.php" method="POST">
            <div class="form-group">
                <label>Nombre del Producto</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" class="form-control" rows="3"></textarea>
            </div>
            
            <div class="d-flex gap-2 form-group">
                <div class="flex-1">
                    <label>Cantidad Inicial</label>
                    <input type="number" name="cantidad" class="form-control" value="0" min="0" required>
                </div>
                <div class="flex-1">
                    <label>Precio ($)</label>
                    <input type="number" name="precio" class="form-control" step="0.01" min="0" required>
                </div>
            </div>
            
            <div class="d-flex gap-2 mt-30">
                <a href="index.php" class="btn btn-outline-danger flex-1">Cancelar</a>
                <button type="submit" class="btn btn-success flex-1">Guardar Producto</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
