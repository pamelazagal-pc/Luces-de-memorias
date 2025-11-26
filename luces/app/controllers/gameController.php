<?php

    // Lógica para el controlador de juegos
    if(isset($_GET['action'])){
        $action = $_GET['action'];

        switch($action){
            case 'anagrama':
                // Lógica para el juego de Anagrama
                // Redirige al punto de entrada del juego de Anagrama
                header("Location: ../games/anagrama/index.html");
                exit();
            case 'ahorcado':
                // Lógica para el juego de Ahorcado
                // Redirige al punto de entrada del juego de Ahorcado
                header("Location: ../games/ahorcado/index.php");
                exit();
            case 'memorama':
                // Lógica para el juego de Memorama
                // Redirige al punto de entrada del juego de Memorama
                header("Location: ../games/memorama/index.php");
                exit();
            case 'diferencias':
                // Lógica para el juego de Diferencias
                // Redirige al punto de entrada del juego de Diferencias
                header("Location: ../games/diferencias/index.php");
                exit();
            default:
                // Mostrar el menú de selección de juegos por defecto
                include '../views/game_selection.php';
                break;
        }
    }else{
        // Mostrar el menú de selección de juegos por defecto
        include '../views/game_selection.php';
    }

?>
