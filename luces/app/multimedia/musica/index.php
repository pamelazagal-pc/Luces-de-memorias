<?php
// Iniciar sesión si no está iniciada
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // Definir la ruta base para las vistas
    $base_view_path = 'app/views/';

    // Lógica de enrutamiento simple
    if (isset($_GET['action'])) {
        $action = $_GET['action'];
        
        switch ($action) {
            case 'play':
                // Cargar la vista del reproductor
                $video_id = $_GET['v'] ?? '';
                include $base_view_path . 'player.php';
                break;
            default:
                // Acción por defecto: mostrar la selección de música
                include $base_view_path . 'selection.php';
                break;
        }
    } else {
        // Acción por defecto: mostrar la selección de música
        include $base_view_path . 'selection.php';
    }
?>
