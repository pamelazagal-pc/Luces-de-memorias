<?php
// Iniciar sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar si el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    // Si no está logueado, redirigir al login
    header('Location: index.php?action=login');
    exit();
}

// Obtener el ID del usuario de la sesión
$idUsuario = $_SESSION['user_id'];

// Incluir el controlador de reportes
require_once __DIR__ . '/app/controllers/reportController.php';
require_once __DIR__ . '/config/db_connection.php';

// Verificar la conexión a la base de datos
if ($connection->connect_errno) {
    die("Error de conexión a la base de datos: " . $connection->connect_error);
}

// Crear instancia del controlador y generar el reporte
try {
    $reportController = new reportController($connection);
    $reportController->generarReporte($idUsuario);
} catch (Exception $e) {
    die("Error al generar el reporte: " . $e->getMessage());
}

// Cerrar la conexión
$connection->close();
?>
