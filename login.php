<?php
/**
 * Página de inicio de sesión (Login)
 * Maneja la autenticación de usuarios y redirección al dashboard
 */

// Iniciar sesión PHP para manejar variables de sesión
session_start();

// Incluir archivo de conexión a la base de datos
require 'includes/conexion.php';

// Array para almacenar mensajes de error
$errors = [];

// Verificar si se envió el formulario (método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener y limpiar datos del formulario
    $email = trim($_POST['email'] ?? '');     // Eliminar espacios
    $password = $_POST['password'] ?? '';      // Obtener contraseña

    // Validar formato de correo electrónico
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Correo inválido.';
    }
    // Validar que la contraseña no esté vacía
    if (empty($password)) {
        $errors[] = 'Ingresa la contraseña.';
    }

    // Si no hay errores de validación, intentar login
    if (empty($errors)) {
        // Preparar consulta SQL (evita inyección SQL)
        $stmt = $mysqli->prepare('SELECT id, nombre, correo, contraseña FROM usuarios WHERE correo = ? LIMIT 1');
        $stmt->bind_param('s', $email);  // 's' indica parámetro string
        $stmt->execute();
        
        // Obtener resultado de la consulta
        $result = $stmt->get_result();
        
        // Si encontramos el usuario
        if ($user = $result->fetch_assoc()) {
            // Verificar si la contraseña coincide
            if (password_verify($password, $user['contraseña'])) {
                // Login exitoso: guardar datos en sesión
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nombre'];
                // Redirigir al dashboard
                header('Location: dashboard.php');
                exit;
            } else {
                // Contraseña incorrecta
                $errors[] = 'Contraseña incorrecta.';
            }
        } else {
            // Usuario no encontrado
            $errors[] = 'No existe una cuenta con ese correo.';
        }
        // Cerrar la consulta preparada
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - Tareas Mágicas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gradient">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card shadow-lg">
          <div class="card-body p-4">
            <h3 class="card-title text-center mb-3">Inicia sesión</h3>
            <?php if (!empty($errors)): ?>
              <div class="alert alert-danger">
                <?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?>
              </div>
            <?php endif; ?>
            <form method="post" novalidate>
              <div class="mb-3">
                <label class="form-label">Correo</label>
                <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
              </div>
              <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <div class="d-grid mb-3">
                <button class="btn btn-primary btn-lg" type="submit">Entrar</button>
              </div>
            </form>
            <div class="text-center">
              ¿No tienes cuenta? <a href="registro.php">Regístrate</a>
            </div>
          </div>
        </div>
        <p class="text-center text-muted mt-3">Diseño moderno con animaciones suaves.</p>
      </div>
    </div>
  </div>
</body>
</html>