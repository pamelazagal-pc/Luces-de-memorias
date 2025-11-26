<?php

class ScoreModel {
    private $conn;
    private $table_detallejuego = "detallejuego";
    private $table_sesion = "sesion";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function saveScore($id_usuario, $puntuacion, $dificultad, $tiempoFinal, $iddiferencia) {
        // Mapear dificultad a categoría
        $categoria = $this->mapDificultadToCategoria($dificultad);
        
        // Calcular tiempo base según la dificultad
        $tiempoBase = $this->getTiempoBase($dificultad);
        
        // Descripción fija para diferencias
        $descripcion = "juego de visualizacion";
        
        // Iniciar transacción
        $this->conn->begin_transaction();
        
        try {
            // 1. Insertar en detallejuego
            $query_detalle = "INSERT INTO " . $this->table_detallejuego . " 
                             (categoria, tiempoBase, descripcion, tiempoFinal, puntuacion, idmemorama, idanagrama, idahorcado, iddiferencia) 
                             VALUES (?, ?, ?, ?, ?, NULL, NULL, NULL, ?)";
            
            $stmt_detalle = $this->conn->prepare($query_detalle);
            
            if (!$stmt_detalle) {
                throw new Exception("Error al preparar consulta de detallejuego: " . $this->conn->error);
            }
            
            // Los parámetros son: categoria, tiempoBase, descripcion, tiempoFinal, puntuacion, iddiferencia
            $stmt_detalle->bind_param("sdsdii", $categoria, $tiempoBase, $descripcion, $tiempoFinal, $puntuacion, $iddiferencia);
            
            if (!$stmt_detalle->execute()) {
                throw new Exception("Error al insertar en detallejuego: " . $stmt_detalle->error);
            }
            
            // Obtener el ID del detalle juego insertado
            $iddetallejuego = $this->conn->insert_id;
            $stmt_detalle->close();
            
            // 2. Insertar en sesion
            $query_sesion = "INSERT INTO " . $this->table_sesion . " 
                            (fecha, idusuario, iddetallejuego, idmusica, idlectura) 
                            VALUES (NOW(), ?, ?, NULL, NULL)";
            
            $stmt_sesion = $this->conn->prepare($query_sesion);
            
            if (!$stmt_sesion) {
                throw new Exception("Error al preparar consulta de sesion: " . $this->conn->error);
            }
            
            $stmt_sesion->bind_param("ii", $id_usuario, $iddetallejuego);
            
            if (!$stmt_sesion->execute()) {
                throw new Exception("Error al insertar en sesion: " . $stmt_sesion->error);
            }
            
            $stmt_sesion->close();
            
            // Confirmar transacción
            $this->conn->commit();
            
            return true;
            
        } catch (Exception $e) {
            // Revertir transacción en caso de error
            $this->conn->rollback();
            error_log("Error en saveScore: " . $e->getMessage());
            return $e->getMessage();
        }
    }
    
    private function mapDificultadToCategoria($dificultad) {
        switch(strtolower($dificultad)) {
            case "easy":
                return "easy";
            case "medium":
                return "medium";
            case "hard":
                return "hard";
            default:
                return "easy";
        }
    }
    
    private function getTiempoBase($dificultad) {
        switch(strtolower($dificultad)) {
            case "easy": // 5 diferencias - tiempo promedio 4 minutos
                return 4.0;
            case "medium": // 10 diferencias - tiempo promedio 5 minutos
                return 5.0;
            case "hard": // 15 diferencias - tiempo promedio 6 minutos
                return 6.0;
            default:
                return 4.0;
        }
    }
}
?>
