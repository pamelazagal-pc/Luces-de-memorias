<?php

class DiagnosticoModel {
    private $connection;

    public function __construct($connection) {
        $this->connection = $connection;
    }

    public function insertarDiagnostico($idUsuario, $p1, $p2, $p3, $p4, $p5) {
        // La tabla diagnostico tiene idDiagnostico como INT NOT NULL, pero no es AUTO_INCREMENT.
        // Asumiremos que el idDiagnostico debe ser el mismo que el idUsuario para mantener la relación 1:1,
        // o que el campo idDiagnostico debería ser AUTO_INCREMENT.
        // Dado que el campo idDiagnostico no es AUTO_INCREMENT, usaremos el idUsuario como clave primaria.
        // Nota: Si idDiagnostico fuera AUTO_INCREMENT, no necesitaríamos pasarlo.
        // Para evitar problemas de clave primaria, usaremos el idUsuario como idDiagnostico.
        
        $query = "INSERT INTO diagnostico (idDiagnostico, pregunta1, pregunta2, pregunta3, pregunta4, pregunta5, idUsuario) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->connection->prepare($query);
        
        // Los valores de las preguntas son del 1 al 5, por lo que los guardaremos como strings.
        $p1_str = (string)$p1;
        $p2_str = (string)$p2;
        $p3_str = (string)$p3;
        $p4_str = (string)$p4;
        $p5_str = (string)$p5;

        $stmt->bind_param("isssssi", $idUsuario, $p1_str, $p2_str, $p3_str, $p4_str, $p5_str, $idUsuario);

        if ($stmt->execute()) {
            return true;
        } else {
return $this->connection->error;
        }
    }
}
?>
