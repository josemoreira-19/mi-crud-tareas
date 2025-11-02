<?php
/**
 * Archivo de conexión a la base de datos MySQL
 * Este archivo establece la conexión con la base de datos y configura el charset
 */

// Configuración de la base de datos
$DB_HOST = '127.0.0.1';   // Servidor MySQL (localhost)
$DB_USER = 'root';        // Usuario de MySQL
$DB_PASS = '';           // Contraseña (por defecto vacía en XAMPP)
$DB_NAME = 'tareas_app';  // Nombre de la base de datos

// Crear conexión usando mysqli
// mysqli es una extensión mejorada de MySQL para PHP
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Verificar si hay error en la conexión
if ($mysqli->connect_errno) {
    // Si hay error, terminar el script y mostrar el mensaje
    die('Error de conexión a la base de datos: ' . $mysqli->connect_error);
}

// Establecer el conjunto de caracteres a UTF-8
// utf8mb4 permite emojis y caracteres especiales
$mysqli->set_charset('utf8mb4');
?>