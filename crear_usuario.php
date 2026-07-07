<?php
include 'conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);
    $rol = $_POST['rol'];

    if (!empty($user) && !empty($pass) && in_array($rol, ['admin', 'vendedor'])) {
        try {
            // Encriptamos la contraseña antes de guardarla
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            
            $sql = "INSERT INTO usuarios (username, password, rol) VALUES (:user, :pass, :rol)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':user' => $user, ':pass' => $hash, ':rol' => $rol]);
            
            header("Location: usuarios.php");
            exit();
        } catch (PDOException $e) {
            $error = "Error: El nombre de usuario probablemente ya existe.";
        }
    } else {
        $error = "Por favor, completa todos los campos correctamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-light mt-5">
<div class="container" style="max-width: 500px;">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white"><h5>Agregar Usuario</h5></div>
        <div class="card-body">
            <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
            
            <form action="crear_usuario.php" method="POST">
                <div class="mb-3">
                    <label>Nombre de Usuario</label>
                    <input type="text" name="username" class="form-control" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label>Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Rol del Sistema</label>
                    <select name="rol" class="form-select" required>
                        <option value="vendedor">Vendedor</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>