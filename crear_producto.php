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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Agregar Nuevo Producto</h4>
        </div>
        <div class="card-body">
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="crear_producto.php" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nombre del Producto</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Cantidad Inicial</label>
                        <input type="number" name="cantidad" class="form-control" value="0" min="0" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Precio ($)</label>
                        <!-- step="0.01" permite ingresar decimales en el input -->
                        <input type="number" name="precio" class="form-control" step="0.01" min="0" required>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-success">Guardar Producto</button>
                </div>
            </form>
            
        </div>
    </div>
</div>

</body>
</html>