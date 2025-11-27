<?php

class DiagnosticoModel {
    private $connection;

    /**
     * Constructor de la clase DiagnosticoModel.
     * Salidas: void
     */
    public function __construct($connection) {
        $this->connection = $connection;
    }

    /**
     * Inserta un nuevo registro de diagnóstico en la base de datos.
     *
     * Retorna: bool|string Retorna true si la inserción fue exitosa, o un string con el mensaje de error de la base de datos.
     */
    public function insertarDiagnostico($idUsuario, $p1, $p2, $p3, $p4, $p5) {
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
