<?php

class reportModel{
    private $connection;
    
    /**
     * Constructor de la clase reportModel.
     *
     * @Parametros: mysqli $connection Objeto de conexión a la base de datos.
     * @Retornos: void
     */
    public function __construct($connection){
        $this->connection = $connection;
    }
    
    /**
     * Obtiene todos los datos necesarios para generar el reporte de un usuario.
     *
     * @Parametros: int $idUsuario ID del usuario.
     * @Retornos: array|null Retorna un array con 'usuario', 'sesiones', 'estadisticas' y 'estadisticas_por_juego', o null si el usuario no existe.
     * @Salidas: array 'usuario' Información básica del usuario.
     * @Salidas: array 'sesiones' Historial detallado de sesiones de juego.
     * @Salidas: array 'estadisticas' Estadísticas generales (total de sesiones, promedio de puntos, etc.).
     * @Salidas: array 'estadisticas_por_juego' Estadísticas agregadas por tipo de juego.
     */
    public function obtenerDatosReporteUsuario($idUsuario){
        // Consulta para obtener información básica del usuario
        $sql_usuario = "SELECT idUsuario, nombre, apellidos, email, fechaNac FROM usuario  WHERE idUsuario = ?";
        
        $statement = $this->connection->prepare($sql_usuario);
        $statement->bind_param("i", $idUsuario);
        $statement->execute();
        $result_usuario = $statement->get_result();
        $usuario = $result_usuario->fetch_assoc();
        
        if (!$usuario) {
            return null;
        }
        
        // Consulta para obtener todas las sesiones de juego del usuario con detalles
        $sql_sesiones = "SELECT s.idsesion, s.fecha, dj.categoria, dj.descripcion,
        dj.tiempoBase, dj.tiempoFinal, dj.puntuacion,
                            CASE 
                                WHEN dj.idmemorama > 0 THEN 'Memorama'
                                WHEN dj.idanagrama > 0 THEN 'Anagrama'
                                WHEN dj.idahorcado > 0 THEN 'Ahorcado'
                                WHEN dj.iddiferencia > 0 THEN 'Diferencia'
                                ELSE 'Sin juego'
                            END as tipo_juego,
                            CASE 
                                WHEN dj.idmemorama IS NOT NULL THEN m.nombre
                                WHEN dj.idanagrama IS NOT NULL THEN a.respuesta
                                WHEN dj.idahorcado IS NOT NULL THEN ah.respuesta
                                WHEN dj.iddiferencia IS NOT NULL THEN d.respuesta
                                ELSE 'N/A'
                            END as nombre_juego
                        FROM sesion s
                        LEFT JOIN detallejuego dj ON s.iddetallejuego = dj.iddetallejuego
                        LEFT JOIN memorama m ON dj.idmemorama = m.idmemorama
                        LEFT JOIN anagrama a ON dj.idanagrama = a.idanagrama
                        LEFT JOIN ahorcado ah ON dj.idahorcado = ah.idahorcado
                        LEFT JOIN diferencia d ON dj.iddiferencia = d.iddiferencia
                        WHERE s.idusuario = ?
                        ORDER BY s.fecha DESC, s.idsesion DESC";
        
        $statement = $this->connection->prepare($sql_sesiones);
        $statement->bind_param("i", $idUsuario);
        $statement->execute();
        $result_sesiones = $statement->get_result();
        
        $sesiones = [];
        while ($row = $result_sesiones->fetch_assoc()) {
            $sesiones[] = $row;
        }
        
        // Consulta para obtener estadísticas generales del usuario
        $sql_estadisticas = "SELECT 
        COUNT(DISTINCT s.idsesion) as total_sesiones,
        COUNT(DISTINCT CASE WHEN dj.iddetallejuego IS NOT NULL THEN s.idsesion END) as sesiones_con_juego,
        COALESCE(SUM(dj.puntuacion), 0) as puntos_totales,
        COALESCE(AVG(dj.puntuacion), 0) as promedio_puntos,
        COALESCE(AVG(dj.tiempoFinal), 0) as promedio_tiempo
        FROM sesion s LEFT JOIN detallejuego dj ON s.iddetallejuego = dj.iddetallejuego
        WHERE s.idusuario = ?";
        
        $statement = $this->connection->prepare($sql_estadisticas);
        $statement->bind_param("i", $idUsuario);
        $statement->execute();
        $result_estadisticas = $statement->get_result();
        $estadisticas = $result_estadisticas->fetch_assoc();
        
        // Consulta para obtener estadísticas por tipo de juego
        $sql_por_juego = "SELECT 
                            CASE 
                                WHEN dj.idmemorama > 0 THEN 'Memorama'
                                WHEN dj.idanagrama > 0 THEN 'Anagrama'
                                WHEN dj.idahorcado > 0 THEN 'Ahorcado'
                                WHEN dj.iddiferencia > 0 THEN 'Diferencia'
                            END as tipo_juego,
                            COUNT(*) as veces_jugado,
                            COALESCE(SUM(dj.puntuacion), 0) as puntos_totales,
                            COALESCE(AVG(dj.puntuacion), 0) as promedio_puntos,
                            COALESCE(AVG(dj.tiempoFinal), 0) as promedio_tiempo,
                            COALESCE(MIN(dj.tiempoFinal), 0) as mejor_tiempo
                        FROM sesion s
                        INNER JOIN detallejuego dj ON s.iddetallejuego = dj.iddetallejuego
                        WHERE s.idusuario = ?
                        GROUP BY tipo_juego
                        ORDER BY tipo_juego";
        
        $statement = $this->connection->prepare($sql_por_juego);
        $statement->bind_param("i", $idUsuario);
        $statement->execute();
        $result_por_juego = $statement->get_result();
        
        $estadisticas_por_juego = [];
        while ($row = $result_por_juego->fetch_assoc()) {
            $estadisticas_por_juego[] = $row;
        }
        
        // Retornar todos los datos en un array estructurado
        return [
            'usuario' => $usuario,
            'sesiones' => $sesiones,
            'estadisticas' => $estadisticas,
            'estadisticas_por_juego' => $estadisticas_por_juego
        ];
    }


    /**
     * Obtiene los datos de conteo de juegos jugados por tipo para la gráfica de pastel.
     *
     * @Parametros: int $idUsuario ID del usuario.
     * @Retornos: array Retorna un array con el formato [[tipo_juego, total_jugado], ...].
     * @Salidas: array Datos en formato compatible con PHPlot para la gráfica de pastel.
     */
    public function obtenerDatosGraficaJuegos($idUsuario){
        $sql_statement = "SELECT 
                            CASE 
                                WHEN dj.idmemorama > 0 THEN 'Memorama'
                                WHEN dj.idanagrama > 0 THEN 'Anagrama'
                                WHEN dj.idahorcado > 0 THEN 'Ahorcado'
                                WHEN dj.iddiferencia > 0 THEN 'Diferencia'
                            END as tipo_juego,
                            COUNT(*) as total
                        FROM sesion s
                        INNER JOIN detallejuego dj ON s.iddetallejuego = dj.iddetallejuego
                        WHERE s.idusuario = ?
                        GROUP BY tipo_juego
                        ORDER BY total DESC";
        
        $statement = $this->connection->prepare($sql_statement);
        $statement->bind_param("i", $idUsuario);
        $statement->execute();
        $result = $statement->get_result();
        
        $data = [];
        while($row = $result->fetch_assoc()){
            // Formato de datos para PHPlot: [etiqueta, valor]
            $data[] = [$row['tipo_juego'], $row['total']];
        }
        
        Retornos: $data;
    }
}

?>
