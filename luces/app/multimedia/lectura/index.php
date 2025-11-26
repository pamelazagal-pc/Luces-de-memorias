<?php
/* solo manda la ruta a la selección de lecturas */
    require_once "app/controllers/LecturaController.php";
    $controller = new LecturaController();
    $controller->handleRequest();
?>
