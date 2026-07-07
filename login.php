<?php
include 'conexion.php';

// Si el usuario ya está logueado, lo redirigimos automáticamente a la página principal
if (isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

$error_mensaje = "";

// LÓGICA DE PROCESAMIENTO: Solo se ejecuta si el usuario presiona el botón de "Ingresar"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Limpiamos los datos de espacios en blanco adicionales
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    if (!empty($user) && !empty($pass)) {
        try {
            // Buscamos si el usuario existe en la base de datos
            $sql = "SELECT * FROM usuarios WHERE username = :user LIMIT 1";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':user' => $user]);
            $usuario_encontrado = $stmt->fetch(PDO::FETCH_ASSOC);

            // VERIFICACIÓN: password_verify compara la clave escrita con el hash de la BD.
            if ($usuario_encontrado && password_verify($pass, $usuario_encontrado['password'])) {
                // SESIONES EFICACES: Guardamos los datos clave en la sesión del servidor.
                $_SESSION['id_usuario'] = $usuario_encontrado['id_usuario'];
                $_SESSION['usuario']    = $usuario_encontrado['username'];
                $_SESSION['rol']        = $usuario_encontrado['rol']; // 'admin' o 'vendedor'

                // Redirección inmediata al inventario principal
                header("Location: index.php");
                exit();
            } else {
                $error_mensaje = "Usuario o contraseña incorrectos.";
            }
        } catch (PDOException $e) {
            $error_mensaje = "Error en el sistema: " . $e->getMessage();
        }
    } else {
        $error_mensaje = "Por favor, llena todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>La Sombrilla de Totoro - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
    <style>
        body { background-color: #f4f6f9; }
        .login-container { max-width: 400px; margin-top: 100px; }
    </style>
</head>
<body>

<div class="container login-container">
    <div class="card shadow-sm p-4 rounded bg-white">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-success">La Sombrilla de Totoro</h2>
            <p class="text-muted">Sistema de Inventario</p>
        </div>

        <?php if (!empty($error_mensaje)): ?>
            <div class="alert alert-danger p-2 text-center" style="font-size: 14px;">
                <?php echo $error_mensaje; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label text-secondary">Usuario</label>
                <input type="text" name="username" id="username" class="form-control" required autocomplete="off">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label text-secondary">Contraseña</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100 mt-2">Iniciar Sesión</button>
        </form>
    </div>
</div>

</body>
</html>