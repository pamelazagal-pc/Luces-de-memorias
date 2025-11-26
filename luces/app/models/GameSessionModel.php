<?php

    class GameSessionModel {
        private $connection;
        public $lastQuery; // Variable pública para exponer la última consulta SQL

        public function __construct($connection) {
            $this->connection = $connection;
        }

        public function insertDetalleJuego($data) {
            // Preparar los datos
            $categoria = $this->connection->real_escape_string($data['categoria']);
            // Los valores numéricos no deben tener comillas en la consulta
            $tiempoBase = $data['tiempoBase']; // Dejar como numérico
            $descripcion = $this->connection->real_escape_string($data['descripcion']);
            $tiempoFinal = $this->connection->real_escape_string($data['tiempoFinal']);
            $puntuacion = $data['puntuacion']; // Dejar como numérico
            $gameType = $data['gameType']; // 'memorama', 'anagrama', 'ahorcado', 'diferencia'
            $gameId = (int)$data['gameId']; // ID del juego (1, 2, 3, etc.)

            // Inicializar todas las columnas de ID de juego a NULL
            $idMemorama = 'NULL';
            $idAnagrama = 'NULL';
            $idAhorcado = 'NULL';
            $idDiferencia = 'NULL';

            // Asignar el ID del juego a la columna correcta
            switch ($gameType) {
                case 'memorama':
                    $idMemorama = $gameId;
                    break;
                case 'anagrama':
                    $idAnagrama = $gameId;
                    break;
                case 'ahorcado':
                    $idAhorcado = $gameId;
                    break;
                case 'diferencia':
                    $idDiferencia = $gameId;
                    break;
            }

            // Corregir la sintaxis SQL para valores numéricos (tiempoBase y puntuacion)
            $query = "INSERT INTO detallejuego (categoria, tiempoBase, descripcion, tiempoFinal, puntuacion, idmemorama, idanagrama, idahorcado, iddiferencia) 
                    VALUES ('$categoria', $tiempoBase, '$descripcion', '$tiempoFinal', $puntuacion, $idMemorama, $idAnagrama, $idAhorcado, $idDiferencia)";
            
            $this->lastQuery = $query; // Guardar la consulta

            if ($this->connection->query($query)) {
                return ['success' => true, 'id' => $this->connection->insert_id, 'error' => null];
            } else {
                return ['success' => false, 'id' => null, 'error' => $this->connection->error];
            }
        }

        public function insertSesion($userId, $detalleJuegoId) {
            $userId = (int)$userId;
            $detalleJuegoId = (int)$detalleJuegoId;
            $fecha = date('Y-m-d'); // Formato de fecha para la base de datos
            $query = "INSERT INTO sesion (fecha, idusuario, iddetallejuego) 
                    VALUES ('$fecha', $userId, $detalleJuegoId)";
            
            $this->lastQuery = $query; // Guardar la consulta

            if ($this->connection->query($query)) {
                return ['success' => true, 'error' => null];
            } else {
                return ['success' => false, 'error' => $this->connection->error];
            }
        }
    }
