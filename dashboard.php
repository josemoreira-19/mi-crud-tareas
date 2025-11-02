<?php
session_start();
require 'includes/conexion.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];

// Parámetros de búsqueda/filtrado
$q = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 6;
$offset = ($page - 1) * $perPage;

$where = ' WHERE id_usuario = ? ';
$params = [$userId];
$types = 'i';
if ($q !== '') {
    $where .= " AND (titulo LIKE ? OR descripcion LIKE ?) ";
    $like = "%$q%";
    $params[] = $like;
    $params[] = $like;
    $types .= 'ss';
}
if ($status !== '' && in_array($status, ['pendiente','en progreso','completada'])) {
    $where .= " AND estado = ? ";
    $params[] = $status;
    $types .= 's';
}

// Conteo total
$countSql = "SELECT COUNT(*) as total FROM tareas " . $where;
$stmt = $mysqli->prepare($countSql);
// bind dinámico
$bindNames = [];
$bindNames[] = &$types;
for ($i=0;$i<count($params);$i++) {
    $bindNames[] = & $params[$i];
}
if (!empty($params)) call_user_func_array([$stmt, 'bind_param'], $bindNames);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$total = $res['total'] ?? 0;
$stmt->close();

// Consulta principal con límite
$sql = "SELECT * FROM tareas " . $where . " ORDER BY fecha_creacion DESC LIMIT ?, ?";
$stmt = $mysqli->prepare($sql);
// agregar offset y limit a params
$params[] = $offset;
$params[] = $perPage;
$types .= 'ii';
// rebind
$bindNames = [];
$bindNames[] = &$types;
for ($i=0;$i<count($params);$i++) {
    $bindNames[] = & $params[$i];
}
if (!empty($params)) call_user_func_array([$stmt, 'bind_param'], $bindNames);
$stmt->execute();
$result = $stmt->get_result();

$totalPages = max(1, ceil($total / $perPage));
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - Tareas Mágicas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">Tareas Mágicas</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link">Hola, <?php echo htmlspecialchars($userName); ?></a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Cerrar sesión</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2>Mis tareas</h2>
      <a href="#modalAdd" class="btn btn-primary" data-bs-toggle="modal">+ Nueva tarea</a>
    </div>

    <div class="card mb-3">
      <div class="card-body">
        <form method="get" class="row g-2">
          <div class="col-md-4">
            <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" class="form-control" placeholder="Buscar por título o descripción">
          </div>
          <div class="col-md-3">
            <select name="status" class="form-select">
              <option value="">-- Estado --</option>
              <option value="pendiente" <?php if($status=='pendiente') echo 'selected'; ?>>Pendiente</option>
              <option value="en progreso" <?php if($status=='en progreso') echo 'selected'; ?>>En progreso</option>
              <option value="completada" <?php if($status=='completada') echo 'selected'; ?>>Completada</option>
            </select>
          </div>
          <div class="col-md-2">
            <button class="btn btn-outline-secondary w-100">Filtrar</button>
          </div>
        </form>
      </div>
    </div>

    <div class="row g-3">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm task-card">
            <div class="card-body">
              <h5 class="card-title"><?php echo htmlspecialchars($row['titulo']); ?></h5>
              <p class="card-text small text-muted">Creada: <?php echo $row['fecha_creacion']; ?></p>
              <p class="card-text"><?php echo nl2br(htmlspecialchars($row['descripcion'])); ?></p>
              <p class="card-text"><strong>Vence:</strong> <?php echo $row['fecha_limite'] ?: '-'; ?></p>
              <p class="mb-2"><span class="badge bg-info text-dark"><?php echo $row['estado']; ?></span></p>
              <a href="editar_tarea.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">Editar</a>
              <a href="#" data-id="<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete">Eliminar</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>

    <!-- Paginación -->
    <nav class="mt-4">
      <ul class="pagination">
        <?php for ($p=1;$p<=$totalPages;$p++): ?>
          <li class="page-item <?php if($p==$page) echo 'active'; ?>">
            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page'=>$p])); ?>"><?php echo $p; ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  </div>

  <!-- Modal agregar tarea -->
  <div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="post" action="agregar_tarea.php">
          <div class="modal-header">
            <h5 class="modal-title">Nueva tarea</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Título</label>
              <input name="titulo" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Descripción</label>
              <textarea name="descripcion" class="form-control" rows="4"></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Fecha límite</label>
              <input type="date" name="fecha_limite" class="form-control">
            </div>
            <div class="mb-3">
              <label class="form-label">Estado</label>
              <select name="estado" class="form-select">
                <option value="pendiente">Pendiente</option>
                <option value="en progreso">En progreso</option>
                <option value="completada">Completada</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button class="btn btn-primary" type="submit">Agregar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/scripts.js"></script>
</body>
</html>