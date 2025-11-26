<?php

class ScoreModel {
    private $conn;
    private $table_detallejuego = "detallejuego";
    private $table_sesion = "sesion";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Método para guardar la puntuación completa del juego de memorama
     * Inserta en detallejuego y luego en sesion
     */
    public function saveScore($id_usuario, $puntuacion, $dificultad, $tiempoFinal, $idmemorama) {
        // Mapear dificultad a categoría
        $categoria = $this->mapDificultadToCategoria($dificultad);
        
        // Calcular tiempo base según la dificultad
        $tiempoBase = $this->getTiempoBase($dificultad);
        
        // Descripción fija para memorama
        $descripcion = "Juego de retencion de memoria";
        
        // Iniciar transacción
        $this->conn->begin_transaction();
        
        try {
            // 1. Insertar en detallejuego
            $query_detalle = "INSERT INTO " . $this->table_detallejuego . " 
                             (categoria, tiempoBase, descripcion, tiempoFinal, puntuacion, idmemorama, idanagrama, idahorcado, iddiferencia) 
                             VALUES (?, ?, ?, ?, ?, ?, NULL, NULL, NULL)";
            
            $stmt_detalle = $this->conn->prepare($query_detalle);
            
            if (!$stmt_detalle) {
                throw new Exception("Error al preparar consulta de detallejuego: " . $this->conn->error);
            }
            
            // Nota: El tipo de dato para idmemorama es 'i' (integer)
            $stmt_detalle->bind_param("sdsdii", $categoria, $tiempoBase, $descripcion, $tiempoFinal, $puntuacion, $idmemorama);
            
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
            error_log("Error en saveScore (Memorama): " . $e->getMessage());
            return $e->getMessage();
        }
    }
    
    /**
     * Mapea la dificultad numérica a categoría de texto
     */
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
    
    /**
     * Obtiene el tiempo base promedio según la dificultad
     */
    private function getTiempoBase($dificultad) {
        switch($dificultad) {
            case 1: // Fácil: promedio 4 minutos
                return 4.0;
            case 2: // Medio: promedio 5 minutos
                return 5.0;
            case 3: // Difícil: promedio 6 minutos
                return 6.0;
            default:
                return 4.0;
        }
    }
}
?>
