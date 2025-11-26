<?php

require_once __DIR__ . '/../models/reportModel.php';
require_once __DIR__ . '/../../public/libraries/fpdf/fpdf.php';
require_once __DIR__ . '/../../public/libraries/phplot/phplot.php';

class reportController{
    private $model;
    private $connection;
    
    /**
     * Constructor de la clase reportController.
     * Inicializa la conexión y el modelo de reportes.
     *
     * @param mysqli $connection Objeto de conexión a la base de datos.
     * @return void
     */
    public function __construct($connection){
        $this->connection = $connection;
        $this->model = new reportModel($connection);
    }

    /**
     * Genera un reporte de avance del usuario en formato PDF.
     *
     * @param int $idUsuario ID del usuario para el cual se generará el reporte.
     * @return void Envía el archivo PDF al navegador para su descarga.
     * @output PDF Archivo PDF con el reporte de avance.
     */
    public function generarReporte($idUsuario){
        
        if (empty($idUsuario) || !is_numeric($idUsuario)) {
            die("Error: ID de usuario no proporcionado o inválido.");
        }
     
        $datos = $this->model->obtenerDatosReporteUsuario($idUsuario);
        
        if (!$datos || !$datos['usuario']) {
            die("Error: No se encontraron datos para el usuario especificado.");
        }
        
        $usuario = $datos['usuario'];
        $sesiones = $datos['sesiones'];
        $estadisticas = $datos['estadisticas'];
        $estadisticas_por_juego = $datos['estadisticas_por_juego'];
        $datos_grafica = $this->model->obtenerDatosGraficaJuegos($idUsuario);
        
    
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetMargins(20, 20, 20);
        
        // ==================== ENCABEZADO DEL REPORTE ====================
        $pdf->SetFont("Arial", "B", 20);
        $pdf->SetTextColor(33, 37, 41);
        $pdf->Cell(0, 12, utf8_decode("Reporte de Avance del Usuario"), 0, 1, "C");
        $pdf->Ln(3);
        
        // Línea decorativa
        $pdf->SetDrawColor(0, 123, 255);
        $pdf->SetLineWidth(0.8);
        $pdf->Line(20, $pdf->GetY(), 190, $pdf->GetY());
        $pdf->Ln(8);
        
        // ==================== INFORMACIÓN DEL USUARIO ====================
        $pdf->SetFont("Arial", "B", 14);
        $pdf->SetTextColor(0, 123, 255);
        $pdf->Cell(0, 8, utf8_decode("Información del Usuario"), 0, 1, "L");
        $pdf->Ln(2);
        
        $pdf->SetFont("Arial", "", 11);
        $pdf->SetTextColor(33, 37, 41);
        
        // Nombre completo
        $pdf->SetFont("Arial", "B", 11);
        $pdf->Cell(40, 7, "Nombre:", 0, 0, "L");
        $pdf->SetFont("Arial", "", 11);
        $pdf->Cell(0, 7, utf8_decode($usuario['nombre'] . " " . $usuario['apellidos']), 0, 1, "L");
        
        // Correo electrónico
        $pdf->SetFont("Arial", "B", 11);
        $pdf->Cell(40, 7, utf8_decode("Correo:"), 0, 0, "L");
        $pdf->SetFont("Arial", "", 11);
        $pdf->Cell(0, 7, utf8_decode($usuario['email']), 0, 1, "L");
        
        // Fecha de nacimiento
        $pdf->SetFont("Arial", "B", 11);
        $pdf->Cell(40, 7, "Fecha de Nac.:", 0, 0, "L");
        $pdf->SetFont("Arial", "", 11);
        $pdf->Cell(0, 7, $usuario['fechaNac'], 0, 1, "L");
        
        // Fecha de generación del reporte
        $pdf->SetFont("Arial", "B", 11);
        $pdf->Cell(40, 7, utf8_decode("Fecha de Reporte:"), 0, 0, "L");
        $pdf->SetFont("Arial", "", 11);
        $pdf->Cell(0, 7, date('d/m/Y H:i:s'), 0, 1, "L");
        
        $pdf->Ln(8);
        
        // ==================== ESTADÍSTICAS GENERALES ====================
        $pdf->SetFont("Arial", "B", 14);
        $pdf->SetTextColor(0, 123, 255);
        $pdf->Cell(0, 8, utf8_decode("Estadísticas Generales"), 0, 1, "L");
        $pdf->Ln(2);
        
        // Crear tabla de estadísticas generales
        $pdf->SetFont("Arial", "B", 10);
        $pdf->SetFillColor(0, 123, 255);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetDrawColor(200, 200, 200);
        
        $pdf->Cell(85, 8, utf8_decode("Métrica"), 1, 0, "C", true);
        $pdf->Cell(85, 8, "Valor", 1, 1, "C", true);
        
        // Datos de estadísticas generales
        $pdf->SetFont("Arial", "", 10);
        $pdf->SetTextColor(33, 37, 41);
        $pdf->SetFillColor(240, 240, 240);
        
        $estadisticas_items = [
            ["Total de Sesiones", $estadisticas['total_sesiones']],
            ["Sesiones con Juegos", $estadisticas['sesiones_con_juego']],
            ["Puntos Totales", number_format($estadisticas['puntos_totales'], 0)],
            ["Promedio de Puntos", number_format($estadisticas['promedio_puntos'], 2)],
            ["Promedio de Tiempo (seg)", number_format($estadisticas['promedio_tiempo'], 3)]
        ];
        
        $fill = false;
        foreach ($estadisticas_items as $item) {
            $pdf->Cell(85, 7, utf8_decode($item[0]), 1, 0, "L", $fill);
            $pdf->Cell(85, 7, $item[1], 1, 1, "C", $fill);
            $fill = !$fill;
        }
        
        $pdf->Ln(8);
        
        // ==================== ESTADÍSTICAS POR TIPO DE JUEGO ====================
                // ==================== GRÁFICA DE JUEGOS JUGADOS ====================
        if (count($datos_grafica) > 0) {
            $pdf->AddPage(); // Nueva página para la gráfica
            $pdf->SetFont("Arial", "B", 14);
            $pdf->SetTextColor(0, 123, 255);
            $pdf->Cell(0, 8, utf8_decode("Distribución de Juegos Jugados"), 0, 1, "L");
            $pdf->Ln(2);

            // Crear la gráfica de pastel
            $plot = new PHPlot(800, 600);
            $plot->SetImageBorderType('none');
            $plot->SetPlotType('pie');
            $plot->SetDataType('text-data-single');
            $plot->SetDataValues($datos_grafica);

            // Título y leyendas
            $plot->SetTitle(utf8_decode("Juegos Jugados por el Usuario"));
            $plot->SetLegend(array_column($datos_grafica, 0));

            // Guardar la gráfica en un archivo temporal
            $grafica_path = __DIR__ . '/../../public/media/graphs/grafico_juegos_' . $idUsuario . '.png';
            $plot->SetOutputFile($grafica_path);
            $plot->SetIsInline(true);
            $plot->DrawGraph();

            // Insertar la gráfica en el PDF
            $pdf->Image($grafica_path, $pdf->GetX(), $pdf->GetY(), 170);
            unlink($grafica_path); // Eliminar el archivo de la gráfica después de usarlo

            $pdf->Ln(120); // Espacio después de la gráfica
        }

        

        if (count($estadisticas_por_juego) > 0) {
            $pdf->SetFont("Arial", "B", 14);
            $pdf->SetTextColor(0, 123, 255);
            $pdf->Cell(0, 8, utf8_decode("Estadísticas por Tipo de Juego"), 0, 1, "L");
            $pdf->Ln(2);
            
            // Encabezado de la tabla
            $pdf->SetFont("Arial", "B", 9);
            $pdf->SetFillColor(0, 123, 255);
            $pdf->SetTextColor(255, 255, 255);
            
            $pdf->Cell(35, 8, "Juego", 1, 0, "C", true);
            $pdf->Cell(25, 8, "Jugado", 1, 0, "C", true);
            $pdf->Cell(30, 8, "Pts. Totales", 1, 0, "C", true);
            $pdf->Cell(30, 8, "Prom. Pts.", 1, 0, "C", true);
            $pdf->Cell(25, 8, "Prom. T.", 1, 0, "C", true);
            $pdf->Cell(25, 8, "Mejor T.", 1, 1, "C", true);
            
            // Datos de estadísticas por juego
            $pdf->SetFont("Arial", "", 9);
            $pdf->SetTextColor(33, 37, 41);
            
            $fill = false;
            foreach ($estadisticas_por_juego as $juego) {
                $pdf->Cell(35, 7, utf8_decode($juego['tipo_juego']), 1, 0, "L", $fill);
                $pdf->Cell(25, 7, $juego['veces_jugado'], 1, 0, "C", $fill);
                $pdf->Cell(30, 7, number_format($juego['puntos_totales'], 0), 1, 0, "C", $fill);
                $pdf->Cell(30, 7, number_format($juego['promedio_puntos'], 2), 1, 0, "C", $fill);
                $pdf->Cell(25, 7, number_format($juego['promedio_tiempo'], 3), 1, 0, "C", $fill);
                $pdf->Cell(25, 7, number_format($juego['mejor_tiempo'], 3), 1, 1, "C", $fill);
                $fill = !$fill;
            }
            
            $pdf->Ln(8);
        }
        

        // ==================== HISTORIAL DE SESIONES ====================
        if (count($sesiones) > 0) {
            // Verificar si necesitamos una nueva página
            if ($pdf->GetY() > 220) {
                $pdf->AddPage();
            }
            
            $pdf->SetFont("Arial", "B", 14);
            $pdf->SetTextColor(0, 123, 255);
            $pdf->Cell(0, 8, utf8_decode("Historial de Sesiones (Últimas 10)"), 0, 1, "L");
            $pdf->Ln(2);
            
            // Limitar a las últimas 10 sesiones
            $sesiones_mostrar = array_slice($sesiones, 0, 10);
            
            foreach ($sesiones_mostrar as $index => $sesion) {
                // Verificar si necesitamos una nueva página
                if ($pdf->GetY() > 250) {
                    $pdf->AddPage();
                }
                
                $pdf->SetFont("Arial", "B", 10);
                $pdf->SetTextColor(33, 37, 41);
                $pdf->Cell(0, 6, utf8_decode("Sesión #" . $sesion['idsesion'] . " - Fecha: " . $sesion['fecha']), 0, 1, "L");
                
                $pdf->SetFont("Arial", "", 9);
                
                if ($sesion['tipo_juego'] != 'Sin juego' && $sesion['puntuacion']) {
                    $pdf->Cell(40, 5, utf8_decode("  Tipo de Juego:"), 0, 0, "L");
                    $pdf->Cell(0, 5, utf8_decode($sesion['tipo_juego'] . " - " . $sesion['nombre_juego']), 0, 1, "L");
                    
                    $pdf->Cell(40, 5, utf8_decode("  Categoría:"), 0, 0, "L");
                    $pdf->Cell(0, 5, utf8_decode($sesion['categoria']), 0, 1, "L");
                    
                    $pdf->Cell(40, 5, utf8_decode("  Puntuación:"), 0, 0, "L");
                    $pdf->Cell(0, 5, number_format($sesion['puntuacion'], 0) . " puntos", 0, 1, "L");
                    
                    $pdf->Cell(40, 5, "  Tiempo:", 0, 0, "L");
                    $pdf->Cell(0, 5, number_format($sesion['tiempoFinal'], 3) . " segundos", 0, 1, "L");
                } else {
                    $pdf->Cell(0, 5, utf8_decode("  Sin juego registrado en esta sesión"), 0, 1, "L");
                }
                
                $pdf->Ln(2);
            }
        }
        
        // ==================== PIE DE PÁGINA ====================
        $pdf->SetY(-30);
        $pdf->SetFont("Arial", "I", 8);
        $pdf->SetTextColor(128, 128, 128);
        $pdf->Cell(0, 5, utf8_decode("Reporte generado automáticamente por el Sistema LUCES"), 0, 1, "C");
        $pdf->Cell(0, 5, utf8_decode("Página " . $pdf->PageNo()), 0, 0, "C");
        
        // Generar el PDF y enviarlo al navegador para descarga
        $nombre_archivo = "reporte_avance_" . $usuario['nombre'] . "_" . date('Y-m-d') . ".pdf";
        $pdf->Output('D', $nombre_archivo);
    }
}

// Lógica para ejecutar el controlador
if (isset($_GET['id'])) {
    $idUsuario = (int)$_GET['id'];
    
    // Incluir la conexión a la base de datos
    require_once __DIR__ . '/../../config/db_connection.php';
    
    // Verificar si la conexión falló
    if ($connection->connect_errno) {
        die("Conexión fallida: " . $connection->connect_error);
    }
    
    $controller = new reportController($connection);
    $controller->generarReporte($idUsuario);
} else {
    die("Error: ID de usuario no proporcionado.");
}
?>
