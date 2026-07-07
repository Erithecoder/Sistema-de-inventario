<?php
include 'conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// 1. LÓGICA DE BÚSQUEDA
$busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';

try {
    if ($busqueda !== '') {
        $sql = "SELECT id_usuario, username, rol FROM usuarios WHERE username LIKE :busqueda OR rol LIKE :busqueda";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':busqueda' => '%' . $busqueda . '%']);
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $stmt = $conexion->query("SELECT id_usuario, username, rol FROM usuarios");
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios - La Sombrilla de Totoro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">⬅ Volver al Inventario</a>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Gestión de Usuarios</h2>
        <a href="crear_usuario.php" class="btn btn-primary">Nuevo Usuario</a>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body p-2">
            <form action="usuarios.php" method="GET" class="d-flex m-0">
                <input type="text" name="busqueda" class="form-control me-2" placeholder="Buscar por usuario o rol..." value="<?php echo htmlspecialchars($busqueda); ?>">
                <button type="submit" class="btn btn-success px-4">Buscar</button>
                
                <?php if ($busqueda !== ''): ?>
                    <a href="usuarios.php" class="btn btn-outline-secondary ms-2">Limpiar</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped m-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($usuarios) > 0): ?>
                        <?php foreach ($usuarios as $u): ?>
                            <tr>
                                <td><?php echo $u['id_usuario']; ?></td>
                                <td><?php echo htmlspecialchars($u['username']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $u['rol'] === 'admin' ? 'danger' : 'info'; ?>">
                                        <?php echo ucfirst($u['rol']); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="editar_usuario.php?id=<?php echo $u['id_usuario']; ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                    <?php if ($u['id_usuario'] !== $_SESSION['id_usuario']): ?>
                                        <a href="eliminar_usuario.php?id=<?php echo $u['id_usuario']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este usuario?');">Eliminar</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <?php echo ($busqueda !== '') ? 'No se encontraron usuarios.' : 'No hay usuarios registrados.'; ?>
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