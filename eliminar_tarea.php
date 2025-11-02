<?php
session_start();
require 'includes/conexion.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$userId = $_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $mysqli->prepare('DELETE FROM tareas WHERE id = ? AND id_usuario = ?');
    $stmt->bind_param('ii', $id, $userId);
    $stmt->execute();
    $stmt->close();
}
header('Location: dashboard.php');
exit;
?>