<?php

include_once "app/models/DiagnosticoModel.php";
include_once "config/db_connection.php";

class DiagnosticoController {
    private $model;

    public function __construct($connection) {
        $this->model = new DiagnosticoModel($connection);
    }

public function insertarDiagnostico() {
        // Asegurarse de que los datos POST existen
        if (isset($_POST['idUsuario']) && isset($_POST['p1']) && isset($_POST['p2']) && isset($_POST['p3']) && isset($_POST['p4']) && isset($_POST['p5'])) {
            
            $idUsuario = (int)$_POST['idUsuario'];
            $p1 = (int)$_POST['p1'];
            $p2 = (int)$_POST['p2'];
            $p3 = (int)$_POST['p3'];
            $p4 = (int)$_POST['p4'];
            $p5 = (int)$_POST['p5'];

            $insert = $this->model->insertarDiagnostico($idUsuario, $p1, $p2, $p3, $p4, $p5);

            if ($insert === true) {
                // Éxito: Redirigir a la página principal
                header("Location: ../../index.php");
                exit();
            } else {
                echo "<h1>Error al guardar el diagnóstico en la base de datos.</h1>";
                echo "<p>Detalles del error: " . $insert . "</p>";
                echo "<p>Redirigiendo en 5 segundos...</p>";
                header("refresh:5;url=../../index.php");
                exit();
            }
        } else {
            // Error: Datos incompletos
            echo "<h1>Error: Datos de diagnóstico incompletos.</h1>";
            echo "<p>Por favor, asegúrate de responder todas las preguntas.</p>";
            echo "<p>Redirigiendo en 5 segundos...</p>";
            header("refresh:5;url=diagnostico.php");
            exit();
        }
    }
}


?>
