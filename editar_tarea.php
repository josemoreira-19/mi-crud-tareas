<?php
session_start();
require 'includes/conexion.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$userId = $_SESSION['user_id'];

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: dashboard.php');
    exit;
}

// POST -> actualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $fecha_limite = $_POST['fecha_limite'] ?: null;
    $estado = $_POST['estado'] ?? 'pendiente';

    if ($titulo === '') {
        $_SESSION['flash_error'] = 'El título es requerido.';
        header('Location: editar_tarea.php?id=' . $id);
        exit;
    }

    $stmt = $mysqli->prepare('UPDATE tareas SET titulo = ?, descripcion = ?, fecha_limite = ?, estado = ? WHERE id = ? AND id_usuario = ?');
    $stmt->bind_param('sssiii', $titulo, $descripcion, $fecha_limite, $estado, $id, $userId);
    $stmt->execute();
    $stmt->close();

    header('Location: dashboard.php');
    exit;
}

// GET -> mostrar formulario
$stmt = $mysqli->prepare('SELECT * FROM tareas WHERE id = ? AND id_usuario = ? LIMIT 1');
$stmt->bind_param('ii', $id, $userId);
$stmt->execute();
$res = $stmt->get_result();
if (!$task = $res->fetch_assoc()) {
    header('Location: dashboard.php');
    exit;
}
$stmt->close();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Editar tarea</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
  <div class="container py-4">
    <a href="dashboard.php" class="btn btn-link">← Volver</a>
    <div class="card shadow-sm">
      <div class="card-body">
        <h4>Editar tarea</h4>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Título</label>
            <input name="titulo" class="form-control" required value="<?php echo htmlspecialchars($task['titulo']); ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="4"><?php echo htmlspecialchars($task['descripcion']); ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Fecha límite</label>
            <input type="date" name="fecha_limite" class="form-control" value="<?php echo htmlspecialchars($task['fecha_limite']); ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select">
              <option value="pendiente" <?php if($task['estado']=='pendiente') echo 'selected'; ?>>Pendiente</option>
              <option value="en progreso" <?php if($task['estado']=='en progreso') echo 'selected'; ?>>En progreso</option>
              <option value="completada" <?php if($task['estado']=='completada') echo 'selected'; ?>>Completada</option>
            </select>
          </div>
          <div class="d-grid">
            <button class="btn btn-primary">Guardar cambios</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>