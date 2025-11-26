<?php

    include_once "app/controllers/WordController.php";
    include_once "../../../user_management/config/db_connection.php"; // Reutilizar la conexión

    // Crear el objeto del controlador
    $wordController = new WordController($connection);

    if(isset($_GET['action'])){
        $action = $_GET['action'];

        switch($action){
            case 'consultar':
                $wordController->consultarPalabras();
                break;
            case 'insertar':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $wordController->insertarPalabra();
                } else {
                    $wordController->showInsertForm();
                }
                break;
            case 'editar':
                if (isset($_GET['id'])) {
                    $wordController->showEditForm((int)$_GET['id']);
                } else {
                    echo "ID de palabra no especificado.";
                }
                break;
            case 'actualizar':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $wordController->actualizarPalabra();
                } else {
                    $wordController->consultarPalabras();
                }
                break;
            case 'eliminar':
                if (isset($_GET['id'])) {
                    $wordController->eliminarPalabra((int)$_GET['id']);
                } else {
                    echo "ID de palabra no especificado.";
                }
                break;
            default:
                $wordController->consultarPalabras();
                break;
        }
    } else {
        // Acción por defecto: consultar
        $wordController->consultarPalabras();
    }

?>
