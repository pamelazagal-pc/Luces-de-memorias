<?php

class SessionModel {
    private $connection;

    /**
     * Constructor de la clase SessionModel.
     *
     * @Parametros: mysqli $connection Objeto de conexión a la base de datos.
     * @Retornos: void
     */
    public function __construct($connection) {
        $this->connection = $connection;
    }

    /**
     * Inserta un nuevo registro de sesión en la base de datos.
     *
     * @Parametros: int $idUsuario El ID del usuario que inicia sesión.
     * @Retornos: bool True si la inserción fue exitosa, False en caso contrario.
     */
    public function insertSession($idUsuario) {
        // La tabla se asume 'sesion' y las columnas 'idusuario' y 'fecha'
        $query = "INSERT INTO sesion (idusuario, fecha) VALUES (?, NOW())";
        
        $stmt = $this->connection->prepare($query);
        
        // Verificar si la preparación de la consulta falló
        if ($stmt === false) {
            // Manejar el error de preparación (opcional, pero recomendado)
            error_log("Error al preparar la consulta de sesión: " . $this->connection->error);
            return false;
        }

        // 'i' indica que $idUsuario es un entero
        $stmt->bind_param("i", $idUsuario);
        
        $success = $stmt->execute();
        
        $stmt->close();
        
        return $success;
    }
}
?>
