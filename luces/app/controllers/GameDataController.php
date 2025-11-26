<?php
// Iniciar el buffer de salida para capturar cualquier salida accidental
ob_start();

require_once '../user_management/config/db_connection.php';
require_once '../models/GameSessionModel.php';

// Función para manejar errores de PHP y devolverlos como JSON
function errorHandler($errno, $errstr, $errfile, $errline) {
    // Limpiar cualquier salida que se haya generado antes del error
    ob_clean();
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error interno del servidor (PHP Error).',
        'php_error' => [
            'type' => $errno,
            'message' => $errstr,
            'file' => $errfile,
            'line' => $errline
        ]
    ]);
    exit();
}

// Establecer el manejador de errores
set_error_handler("errorHandler");

// Definir los tiempos base (en minutos) para cada dificultad
// Estos son los límites superiores para obtener la puntuación más alta (100 puntos)
const TIEMPO_BASE_ANAGRAMA = [
    'easy' => 1.5, // 1:30 min
    'medium' => 1.5,
    'hard' => 1.5
];

const TIEMPO_BASE_AHORCADO = [
    'easy' => 4, // 4:00 min
    'medium' => 4,
    'hard' => 4
];

const TIEMPO_BASE_MEMORAMA = [
    'easy' => 3, // 3:00 min
    'medium' => 3,
    'hard' => 3
];

const TIEMPO_BASE_DIFERENCIAS = [
    'easy' => 4, // 4:00 min
    'medium' => 4,
    'hard' => 4
];

// Definir las descripciones de los juegos
const DESCRIPCIONES = [
    'memorama' => 'Juego de retencion de memoria',
    'anagrama' => 'juego de agilidad mental',
    'ahorcado' => 'juego de creatividad',
    'diferencia' => 'juego de visualizacion'
];

// Función principal para manejar la petición
function handleSaveGameData($connection) {
    ob_clean();
    // Establecer cabeceras para respuesta JSON
    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
        return;
    }

    // Leer el cuerpo de la petición JSON
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);
    

    file_put_contents('debug.log', "\n--- " . date('Y-m-d H:i:s') . " ---\n", FILE_APPEND);
    file_put_contents('debug.log', "Datos recibidos: " . print_r($data, true) . "\n", FILE_APPEND);

    // Validar datos mínimos
    if (!isset($data['gameType'], $data['difficulty'], $data['timeFinal'], $data['puntuacion'], $data['userId'], $data['gameId'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Datos incompletos.']);
        return;
    }

    $gameType = $data['gameType'];
    $difficulty = $data['difficulty'];
    $timeFinal = $data['timeFinal']; 
    $puntuacion = $data['puntuacion'];
    $userId = $data['userId'];
    $gameId = $data['gameId'];

    // 1. Obtener tiempoBase y descripción
    $tiempoBaseMap = constant('TIEMPO_BASE_' . strtoupper($gameType));
    $tiempoBase = $tiempoBaseMap[$difficulty] ?? 'N/A'; // Usar 'N/A' si no se encuentra
    $descripcion = DESCRIPCIONES[$gameType] ?? 'Juego Desconocido';

    // 2. Preparar datos para detallejuego
    $detalleJuegoData = [
        'categoria' => $difficulty,
        'tiempoBase' => $tiempoBase, 
        'descripcion' => $descripcion,
        'tiempoFinal' => $timeFinal,
        'puntuacion' => $puntuacion,
        'gameType' => $gameType,
        'gameId' => $gameId
    ];

        // 3. Insertar en detallejuego
        $model = new GameSessionModel($connection);
        $result = $model->insertDetalleJuego($detalleJuegoData);

        // LOG: Registrar la consulta SQL si está disponible
        if (isset($model->lastQuery)) {
            file_put_contents('debug.log', "Última consulta SQL: " . $model->lastQuery . "\n", FILE_APPEND);
        }

        if ($result['success']) {
        $detalleJuegoId = $result['id'];
        // 4. Insertar en sesion
        $sesionResult = $model->insertSesion($userId, $detalleJuegoId);

        if ($sesionResult['success']) {
            echo json_encode(['success' => true, 'message' => 'Datos de juego y sesión guardados exitosamente.', 'detalleJuegoId' => $detalleJuegoId]);
            exit();
        } else {
            // LOG: Error al guardar la sesión
            file_put_contents('debug.log', "Error al guardar sesion: " . $sesionResult['error'] . "\n", FILE_APPEND);
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error al guardar la sesión.', 'db_error' => $sesionResult['error']]);
            exit(); 
        }
    } else {
        // LOG: Error al guardar detallejuego
        file_put_contents('debug.log', "Error al guardar detallejuego: " . $result['error'] . "\n", FILE_APPEND);
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error al guardar el detalle del juego.', 'db_error' => $result['error']]);
            exit(); 
    }
}

if (isset($connection) && $connection instanceof mysqli) {
    handleSaveGameData($connection);
    $connection->close();
} else {
    // Si la conexión falló, devolver un error JSON
    ob_clean();
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos.']);
    exit(); // Usar exit() en lugar de die() para mayor claridad
}

// Finalizar el buffer de salida
ob_end_flush();