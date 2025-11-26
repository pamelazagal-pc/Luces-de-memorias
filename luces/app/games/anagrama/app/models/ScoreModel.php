<?php

class ScoreModel {
    private $conn;
    private $table_detallejuego = "detallejuego";
    private $table_sesion = "sesion";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function saveScore($id_usuario, $puntuacion, $dificultad, $tiempoFinal, $idanagrama) {
        // Mapear dificultad a categoría
        $categoria = $this->mapDificultadToCategoria($dificultad);
        
        // Calcular tiempo base según la dificultad
        $tiempoBase = $this->getTiempoBase($dificultad);
        
        // Descripción fija para anagrama
        $descripcion = "juego de agilidad mental";
        
        // Iniciar transacción
        $this->conn->begin_transaction();
        
        try {
            // 1. Insertar en detallejuego
            $query_detalle = "INSERT INTO " . $this->table_detallejuego . " 
                             (categoria, tiempoBase, descripcion, tiempoFinal, puntuacion, idmemorama, idanagrama, idahorcado, iddiferencia) 
                             VALUES (?, ?, ?, ?, ?, NULL, ?, NULL, NULL)";
            
            $stmt_detalle = $this->conn->prepare($query_detalle);
            
            if (!$stmt_detalle) {
                throw new Exception("Error al preparar consulta de detallejuego: " . $this->conn->error);
            }
            
            $stmt_detalle->bind_param("sdsdii", $categoria, $tiempoBase, $descripcion, $tiempoFinal, $puntuacion, $idanagrama);
            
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
            error_log("Error en el guardado del puntaje: " . $e->getMessage());
            return false;
        }
    }
    
    private function mapDificultadToCategoria($dificultad) {
        switch($dificultad) {
            case 1:
                return "easy";
            case 2:
                return "medium";
            case 3:
                return "hard";
            default:
                return "easy";
        }
    }
    
    private function getTiempoBase($dificultad) {
        switch($dificultad) {
            case 1: // Fácil: promedio entre 90s (1:30)
                return 1.5;
            case 2: // Medio: promedio entre 90-150s (1:30-2:30)
                return 2.0; 
            case 3: // Difícil: promedio entre 150-180s (2:30-3:00)
                return 2.5;
            default:
                return 1.5;
        }
    }

}
?>
