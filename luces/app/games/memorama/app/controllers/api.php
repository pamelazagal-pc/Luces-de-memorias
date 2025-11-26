<?php
header('Content-Type: application/json');

// Incluir la conexión a la base de datos
include_once "../../../../user_management/config/db_connection.php";
include_once "../models/ScoreModel.php";

// Lógica de enrutamiento
if (isset($_GET['action']) && $_GET['action'] === 'save_score') {
    $scoreModel = new ScoreModel($connection);

    $data = json_decode(file_get_contents("php://input"));

    if ($data && isset($data->userId) && isset($data->score) && isset($data->dificultad) && isset($data->tiempoFinal) && isset($data->idmemorama)) {
        
        // El tiempoFinal viene en segundos desde JS, se pasa directamente
        $result = $scoreModel->saveScore($data->userId, $data->score, $data->dificultad, $data->tiempoFinal, $data->idmemorama);
        
        if ($result === true) {
            echo json_encode(["success" => true, "message" => "Puntuación guardada con éxito."]);
        } else {
            // Si no es true, es el mensaje de error de la excepción
            echo json_encode(["success" => false, "message" => "Error al guardar la puntuación: " . $result]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Datos incompletos para guardar la puntuación."]);
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Petición no válida."));
}

// Cerrar la conexión
$connection = null;
?>
