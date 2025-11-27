<?php

class SuperusuarioModel {
    private $connection;
    private $table = "superusuario";

    public function __construct($connection) {
        $this->connection = $connection;
    }

    // Método para insertar un nuevo superusuario
    public function insertarSuperusuario($idUsuario, $nom, $ape, $fenaci, $telefono, $email, $relacion, $contraseña) {
        $sql_statement = "INSERT INTO {$this->table} (idUsuario, nom, ape, fenaci, telefono, email, relacion, contraseña) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $statement = $this->connection->prepare($sql_statement);
        // i: idUsuario (int), sssssss: los 7 campos restantes (string)
        $statement->bind_param("isssssss", $idUsuario, $nom, $ape, $fenaci, $telefono, $email, $relacion, $contraseña);

        return $statement->execute();
    }
    
    // Método para verificar si un usuario ya tiene un superusuario asignado
    public function verificarSuperusuario($idUsuario) {
        $sql_statement = "SELECT idSupUsuario FROM {$this->table} WHERE idUsuario = ?";
        $statement = $this->connection->prepare($sql_statement);
        $statement->bind_param("i", $idUsuario);
        $statement->execute();
        $result = $statement->get_result();
        return $result->num_rows > 0;
    }

    /**
     * Método para verificar si un correo electrónico ya existe en la tabla superusuario.
     * @param string $email - Correo electrónico a verificar.
     * @return bool - True si el correo existe, False en caso contrario.
     */
    public function verificarCorreoExistenteCuidador($email) {
        $sql_statement = "SELECT idSupUsuario FROM {$this->table} WHERE email = ?";
        $statement = $this->connection->prepare($sql_statement);
        $statement->bind_param("s", $email);
        $statement->execute();
        $statement->store_result();
        
        return $statement->num_rows > 0;
    }

    // Método para verificar el login del cuidador
    public function loginCuidador($email, $password){
        $sql_statement = "SELECT idSupUsuario, nom, ape, email, contraseña, idUsuario FROM {$this->table} WHERE email = ?";
        $statement = $this->connection->prepare($sql_statement);
        $statement->bind_param("s", $email);
        $statement->execute();
        $result = $statement->get_result();
        $cuidador = $result->fetch_assoc();

        if ($cuidador) {
            // Asumo que la contraseña está hasheada, aunque el esquema SQL sugiere que no
            // Si la contraseña no está hasheada, se usaría: if ($password === $cuidador['contraseña'])
            // Basado en el SuperusuarioController.php original, la contraseña NO está hasheada en la tabla
            // del superusuario, pero el código de registro en SuperusuarioController.php sí la hashea.
            // Voy a asumir que SÍ está hasheada, como es la práctica moderna y segura.
            // Si el usuario reporta un error de login, se revisará si la contraseña no está hasheada.
            
            // Revisando el volcado SQL, la contraseña está hasheada:
            // INSERT INTO `superusuario` ... `contraseña` ... '$2y$10$i4M.uRia8ZAe.QWYtknMAuwCo3KjmNn77HoPm'
            
            if (password_verify($password, $cuidador['contraseña'])) {
                unset($cuidador['contraseña']);
                return $cuidador;
            }
        }
        return false;
    }
}

?>
