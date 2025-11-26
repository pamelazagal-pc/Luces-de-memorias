<?php
session_start();

if (isset($_GET['dificultad'])) {
    // Si se ha seleccionado una dificultad, servir la vista del juego
    $dificultad = (int)$_GET['dificultad'];
    
    // Validar la dificultad
    if ($dificultad >= 1 && $dificultad <= 3) {
        // Pasamos la dificultad a la vista a través de una variable PHP
        $current_difficulty = $dificultad;
        
	        $view_path = '../views/game.php';
        if (file_exists($view_path)) {
            include $view_path;
        } else {
            echo "Error: Vista del juego no encontrada.";
        }
    } else {
        // Dificultad inválida, redirigir a la selección
        header("Location: anagramaController.php");
        exit();
    }
} else {
    // Si no se ha seleccionado dificultad, servir la vista de selección de dificultad
    $view_path = '../views/anagrama_selection.html';
    if (file_exists($view_path)) {
        include $view_path;
    } else {
        echo "Error: Vista de selección de dificultad no encontrada.";
    }
}

?>
