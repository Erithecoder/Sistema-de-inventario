<?php
include 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$rol_usuario = $_SESSION['rol'];

// 1. LÓGICA DE BÚSQUEDA
// Capturamos el término de búsqueda si existe, sino lo dejamos vacío
$busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';

try {
    if ($busqueda !== '') {
        // Si hay búsqueda, usamos LIKE para buscar en nombre o descripción
        $sql = "SELECT * FROM productos WHERE nombre LIKE :busqueda OR descripcion LIKE :busqueda";
        $stmt = $conexion->prepare($sql);
        // Los comodines % indican que el texto puede estar en cualquier parte de la palabra
        $stmt->execute([':busqueda' => '%' . $busqueda . '%']);
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // Si no hay búsqueda, traemos todo normalmente
        $sql = "SELECT * FROM productos";
        $stmt = $conexion->query($sql);
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    die("Error al cargar los productos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario - La Sombrilla de Totoro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-5 shadow-sm py-2">
    <div class="container">
        
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="logo.png" alt="Logo Totoro" height="80" class="me-3" 
                 style="filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.3)); margin-top: -10px; margin-bottom: -10px; position: relative; z-index: 10;">
            <span class="fw-bold fs-4">La Sombrilla de Totoro</span> 
        </a>
        
        <div class="d-flex align-items-center">
            <span class="navbar-text text-white me-3 mb-0">
                Hola, <b><?php echo htmlspecialchars($_SESSION['usuario']); ?></b> (<?php echo ucfirst($rol_usuario); ?>)
            </span>
            <a href="logout.php" class="btn btn-danger btn-sm px-3 py-1 fw-bold d-inline-flex align-items-center justify-content-center" style="min-width: 110px;">
                Cerrar Sesión
            </a>
        </div>
        
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Inventario de Productos</h2>
        <div>
            <?php if ($rol_usuario === 'admin'): ?>
                <a href="usuarios.php" class="btn btn-secondary">Gestionar Usuarios</a>
                <a href="crear_producto.php" class="btn btn-primary">Nuevo Producto</a>
            <?php endif; ?>
            <a href="reporte.php" class="btn btn-warning" target="_blank">Imprimir PDF</a>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body p-2">
            <form action="index.php" method="GET" class="d-flex m-0">
                <input type="text" name="busqueda" class="form-control me-2" placeholder="Buscar por nombre o descripción..." value="<?php echo htmlspecialchars($busqueda); ?>">
                <button type="submit" class="btn btn-success px-4">Buscar</button>
                
                <?php if ($busqueda !== ''): ?>
                    <a href="index.php" class="btn btn-outline-secondary ms-2">Limpiar</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped table-hover m-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <?php if ($rol_usuario === 'admin'): ?>
                            <th class="text-center">Acciones</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($productos) > 0): ?>
                        <?php foreach ($productos as $producto): ?>
                            <tr>
                                <td><?php echo $producto['id_producto']; ?></td>
                                <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($producto['descripcion']); ?></td>
                                <td>
                                    <?php if ($producto['cantidad'] <= 5): ?>
                                        <span class="badge bg-danger"><?php echo $producto['cantidad']; ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success"><?php echo $producto['cantidad']; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                                
                                <?php if ($rol_usuario === 'admin'): ?>
                                    <td class="text-center">
                                        <a href="editar_producto.php?id=<?php echo $producto['id_producto']; ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                        <a href="eliminar_producto.php?id=<?php echo $producto['id_producto']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Seguro que deseas eliminar esto?');">Eliminar</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <?php echo ($busqueda !== '') ? 'No se encontraron productos que coincidan con su búsqueda.' : 'No hay productos en el inventario.'; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>