<?php
/**
 * Página de registro de usuarios
 * Maneja la creación de nuevas cuentas de usuario con validaciones
 */

// Iniciar sesión PHP
session_start();

// Incluir conexión a la base de datos
require 'includes/conexion.php';

// Array para almacenar errores de validación
$errors = [];

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener y limpiar datos del formulario
    $nombre = trim($_POST['nombre'] ?? '');    // Eliminar espacios del nombre
    $email = trim($_POST['email'] ?? '');      // Eliminar espacios del email
    $password = $_POST['password'] ?? '';      // Contraseña
    $password2 = $_POST['password2'] ?? '';    // Confirmación de contraseña

    // Validaciones de campos
    if (strlen($nombre) < 2) $errors[] = 'El nombre es muy corto.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Correo inválido.';
    if (strlen($password) < 6) $errors[] = 'La contraseña debe tener al menos 6 caracteres.';
    if ($password !== $password2) $errors[] = 'Las contraseñas no coinciden.';

    // Si no hay errores de validación
    if (empty($errors)) {
        // Verificar si el correo ya está registrado
        $stmt = $mysqli->prepare('SELECT id FROM usuarios WHERE correo = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            // El correo ya existe
            $errors[] = 'Ya existe una cuenta con ese correo.';
        } else {
            // Crear hash seguro de la contraseña
            $hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Preparar inserción del nuevo usuario
            $ins = $mysqli->prepare('INSERT INTO usuarios (nombre, correo, contraseña) VALUES (?, ?, ?)');
            $ins->bind_param('sss', $nombre, $email, $hash);
            
            // Intentar crear el usuario
            if ($ins->execute()) {
                // Registro exitoso: guardar datos en sesión
                $_SESSION['user_id'] = $ins->insert_id;
                $_SESSION['user_name'] = $nombre;
                // Redirigir al dashboard
                header('Location: dashboard.php');
                exit;
            } else {
                // Error al crear el usuario
                $errors[] = 'Error al crear la cuenta.';
            }
            // Cerrar la consulta de inserción
            $ins->close();
        }
        // Cerrar la consulta de verificación
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registro - Tareas Mágicas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gradient">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-6">
        <div class="card shadow-lg">
          <div class="card-body p-4">
            <h3 class="card-title text-center mb-3">Crea tu cuenta</h3>
            <?php if (!empty($errors)): ?>
              <div class="alert alert-danger">
                <?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?>
              </div>
            <?php endif; ?>
            <form method="post" novalidate>
              <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" required value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>">
              </div>
              <div class="mb-3">
                <label class="form-label">Correo</label>
                <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
              </div>
              <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Repetir contraseña</label>
                <input type="password" name="password2" class="form-control" required>
              </div>
              <div class="d-grid mb-3">
                <button class="btn btn-success btn-lg" type="submit">Registrarse</button>
              </div>
            </form>
            <div class="text-center">
              ¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>
            </div>
          </div>
        </div>
        <p class="text-center text-muted mt-3">Listo para empezar a organizar tus tareas.</p>
      </div>
    </div>
  </div>
</body>
</html>