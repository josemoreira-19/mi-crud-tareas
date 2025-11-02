<?php
session_start();
require 'includes/conexion.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $fecha_limite = $_POST['fecha_limite'] ?: null;
    $estado = $_POST['estado'] ?? 'pendiente';

    if ($titulo === '') {
        $_SESSION['flash_error'] = 'El título es requerido.';
        header('Location: dashboard.php');
        exit;
    }

    $stmt = $mysqli->prepare('INSERT INTO tareas (titulo, descripcion, fecha_limite, estado, id_usuario) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('ssssi', $titulo, $descripcion, $fecha_limite, $estado, $_SESSION['user_id']);
    $stmt->execute();
    $stmt->close();

    header('Location: dashboard.php');
    exit;
}
header('Location: dashboard.php');
exit;
?>