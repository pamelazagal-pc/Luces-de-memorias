<?php

class SuperusuarioModel {
    private $connection;
    private $table = "superusuario";

    /**
     * Constructor de la clase SuperusuarioModel.
     *
     * Retornos void
     */
    public function __construct($connection) {
        $this->connection = $connection;
    }

    /**
     * Inserta un nuevo registro de Superusuario (Cuidador) en la base de datos.
     *
     * Retornos: bool True si la inserción fue exitosa, False en caso contrario.
     */
    public function insertarSuperusuario($idUsuario, $nom, $ape, $fenaci, $telefono, $email, $relacion, $contraseña) {
        $sql_statement = "INSERT INTO {$this->table} (idUsuario, nom, ape, fenaci, telefono, email, relacion, contraseña) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $statement = $this->connection->prepare($sql_statement);
        // i: idUsuario (int), sssssss: los 7 campos restantes (string)
        $statement->bind_param("isssssss", $idUsuario, $nom, $ape, $fenaci, $telefono, $email, $relacion, $contraseña);

        return $statement->execute();
    }
    
    /**
     * Verifica si un usuario ya tiene un Superusuario (Cuidador) asignado.
     *
     * Retornos: bool True si ya tiene un Superusuario, False en caso contrario.
     */
    public function verificarSuperusuario($idUsuario) {
        $sql_statement = "SELECT idSupUsuario FROM {$this->table} WHERE idUsuario = ?";
        $statement = $this->connection->prepare($sql_statement);
        $statement->bind_param("i", $idUsuario);
        $statement->execute();
        $result = $statement->get_result();
        return $result->num_rows > 0;
    }

    /**
     * Verifica si un correo electrónico ya existe en la tabla superusuario.
     *
     * Retornos: bool True si el correo existe, False en caso contrario.
     */
    public function verificarCorreoExistenteCuidador($email) {
        $sql_statement = "SELECT idSupUsuario FROM {$this->table} WHERE email = ?";
        $statement = $this->connection->prepare($sql_statement);
        $statement->bind_param("s", $email);
        $statement->execute();
        $statement->store_result();
        
        return $statement->num_rows > 0;
    }

    /**
     * Procesa el intento de inicio de sesión para un Superusuario (Cuidador).
     *
     * Retornos: array|bool Retorna un array con los datos del Superusuario (sin la contraseña) si el login es exitoso, o False en caso contrario.
     * Salidas: array Datos del Superusuario: idSupUsuario, nom, ape, email, idUsuario.
     */
    public function loginCuidador($email, $password){
        $sql_statement = "SELECT idSupUsuario, nom, ape, email, contraseña, idUsuario FROM {$this->table} WHERE email = ?";
        $statement = $this->connection->prepare($sql_statement);
        $statement->bind_param("s", $email);
        $statement->execute();
        $result = $statement->get_result();
        $cuidador = $result->fetch_assoc();

        if ($cuidador) {
            // Se asume que la contraseña está hasheada con password_hash()
            if (password_verify($password, $cuidador['contraseña'])) {
                unset($cuidador['contraseña']);
                return $cuidador;
            }
        }
        return false;
    }
}

?>
