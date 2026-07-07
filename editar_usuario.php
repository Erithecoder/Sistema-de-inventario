<?php
include 'conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$error = "";
if (!isset($_GET['id'])) { header("Location: usuarios.php"); exit(); }
$id = (int)$_GET['id'];

// Obtener datos actuales
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id_usuario = :id");
$stmt->execute([':id' => $id]);
$usuario_actual = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario_actual) die("Usuario no existe.");

// Actualizar datos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);
    $rol = $_POST['rol'];

    if (!empty($user) && in_array($rol, ['admin', 'vendedor'])) {
        try {
            if (empty($pass)) {
                // No cambió la contraseña
                $sql = "UPDATE usuarios SET username = :user, rol = :rol WHERE id_usuario = :id";
                $stmt = $conexion->prepare($sql);
                $stmt->execute([':user' => $user, ':rol' => $rol, ':id' => $id]);
            } else {
                // Cambió la contraseña, hay que encriptar la nueva
                $hash = password_hash($pass, PASSWORD_BCRYPT);
                $sql = "UPDATE usuarios SET username = :user, password = :pass, rol = :rol WHERE id_usuario = :id";
                $stmt = $conexion->prepare($sql);
                $stmt->execute([':user' => $user, ':pass' => $hash, ':rol' => $rol, ':id' => $id]);
            }
            header("Location: usuarios.php");
            exit();
        } catch (PDOException $e) {
            $error = "Error al actualizar (quizás el usuario ya existe).";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-light mt-5">
<div class="container" style="max-width: 500px;">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white"><h5>Editar Usuario</h5></div>
        <div class="card-body">
            <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label>Nombre de Usuario</label>
                    <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($usuario_actual['username']); ?>" required>
                </div>
                <div class="mb-3">
                    <label>Nueva Contraseña (Dejar en blanco para mantener la actual)</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Rol del Sistema</label>
                    <select name="rol" class="form-select" required>
                        <option value="vendedor" <?php echo $usuario_actual['rol'] === 'vendedor' ? 'selected' : ''; ?>>Vendedor</option>
                        <option value="admin" <?php echo $usuario_actual['rol'] === 'admin' ? 'selected' : ''; ?>>Administrador</option>
                    </select>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>