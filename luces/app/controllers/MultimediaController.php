<?php

class MultimediaController {

    public function handleRequest() {
        $action = isset($_GET['action']) ? $_GET['action'] : 'default';

        switch ($action) {
            case 'lectura':
                // Redirigir al punto de entrada de la sección de Lectura
                header('Location: ../multimedia/lectura/index.php');
                exit;
            case 'musica':
                $this->showMusicaSelection();
                break;
            default:
                // Por defecto, redirigir a la selección de lectura
                header('Location: ../multimedia/lectura/index.php');
                exit;
        }
    }

    private function showMusicaSelection() {
        // Aquí se incluiría la vista de selección de música
        echo "<h1>Selección de Música (En Construcción)</h1>";
    }
}

?>
