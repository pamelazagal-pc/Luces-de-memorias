<?php
    header('Content-Type: application/json');
    include_once "../../../../user_management/config/db_connection.php";

    // Función para obtener todas las palabras de una dificultad específica
    function getWordsByDifficulty($conn, $dificultad) {
        // Usamos la tabla 'ahorcado' con las columnas 'respuesta' y 'clasificacion'
        $query = "SELECT idahorcado, respuesta, clasificacion FROM ahorcado WHERE dificultad = ? ORDER BY RAND()";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $dificultad);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    if (isset($_GET['dificultad'])) {
        // obtener las palabras
        $dificultad = (int)$_GET['dificultad'];

        // Validar la dificultad
        if ($dificultad >= 1 && $dificultad <= 3) {
            $palabras = getWordsByDifficulty($connection, $dificultad);
            echo json_encode($palabras);
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Dificultad inválida."));
        }
    } else if (isset($_GET['action']) && $_GET['action'] === 'save_score') {

        // Lógica para guardar la puntuación
        include_once "../models/ScoreModel.php";
        $scoreModel = new ScoreModel($connection);

        $data = json_decode(file_get_contents("php://input"));

        if ($data && isset($data->userId) && isset($data->score) && isset($data->dificultad) && isset($data->tiempoFinal) && isset($data->idahorcado)) {
            $result = $scoreModel->saveScore($data->userId, $data->score, $data->dificultad, $data->tiempoFinal, $data->idahorcado);
            if ($result === true) {
                echo json_encode(["success" => true, "message" => "Puntuación guardada con éxito."]);
            } else {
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

    $connection = null;
?>
