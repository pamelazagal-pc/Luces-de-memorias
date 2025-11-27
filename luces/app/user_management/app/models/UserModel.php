<?php

    class UserModel{
        private $connection;
        private $table = "usuario";

        /**
         * Constructor de la clase UserModel.
         *
         */
        public function __construct($connection){

            $this -> connection = $connection;


        }

        /**
         * Registra un nuevo usuario en la base de datos.
         *
         */
        public function registrarUsuario($nombre, $apellidos, $fechaNac, $email, $password){
            // Hashear la contraseña antes de guardarla
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql_statement = "INSERT INTO {$this->table} (nombre, apellidos, fechaNac, email, contraseña) VALUES (?,?,?,?,?)";

            $statement = $this -> connection -> prepare($sql_statement);
            $statement -> bind_param("sssss", $nombre, $apellidos, $fechaNac, $email, $hashed_password);

            return $statement -> execute();
        }

        /**
         * Procesa el inicio de sesión de un usuario.
         *
         * Salidas: array Datos del usuario: idUsuario, nombre, apellidos, email.
         */
        public function login($email, $password){
            $sql_statement = "SELECT idUsuario, nombre, apellidos, email, contraseña FROM {$this->table} WHERE email = ?";
            $statement = $this->connection->prepare($sql_statement);
            $statement->bind_param("s", $email);
            $statement->execute();
            $result = $statement->get_result();
            $user = $result->fetch_assoc();

            if ($user) {
                // Verificar la contraseña hasheada
                if (password_verify($password, $user['contraseña'])) {
                    // Eliminar la contraseña del array antes de devolverlo
                    unset($user['contraseña']);
                    return $user;
                }
            }
            return false;
        }
        
        /**
         * Consulta todos los usuarios en la base de datos.
         *
         * Salidas: mysqli_result Todos los campos de todos los usuarios.
         */
        public function consultarUsuarios(){
            $sql_statement = "SELECT * FROM {$this->table}";

            $result = $this -> connection -> query($sql_statement);

            return $result;

        }

        /**
         * Obtiene la información de un usuario por su ID.
         *
         * Salidas: array Datos del usuario: idUsuario, nombre, apellidos, fechaNac, email, contraseña.
         */
        public function obtenerUsuarioPorId($id){
            $sql_statement = "SELECT * FROM {$this->table} WHERE idUsuario = ?";
            $statement = $this->connection->prepare($sql_statement);
            $statement->bind_param("i", $id);
            $statement->execute();
            $result = $statement->get_result();
            Parametros: $result->fetch_assoc();
        }

        /**
         * Actualiza la información de un usuario.
         *
         */
        public function actualizarUsuario($idUsuario, $nombre, $apellidos, $fechaNac, $email, $contraseña = null){
            if ($contraseña) {
                $sql_statement = "UPDATE {$this->table} SET nombre = ?, apellidos = ?, fechaNac = ?, email = ?, contraseña = ? WHERE idUsuario = ?";
                $statement = $this->connection->prepare($sql_statement);
                $statement->bind_param("sssssi", $nombre, $apellidos, $fechaNac, $email, $contraseña, $idUsuario);
            } else {
                $sql_statement = "UPDATE {$this->table} SET nombre = ?, apellidos = ?, fechaNac = ?, email = ? WHERE idUsuario = ?";
                $statement = $this->connection->prepare($sql_statement);
                $statement->bind_param("ssssi", $nombre, $apellidos, $fechaNac, $email, $idUsuario);
            }
            return $statement->execute();
        }

        /**
         * Elimina un usuario de la base de datos.
         *
         */
        public function eliminarUsuario($idUsuario){
            $sql_statement = "DELETE FROM {$this->table} WHERE idUsuario = ?";
            $statement = $this->connection->prepare($sql_statement);
            $statement->bind_param("i", $idUsuario);
            return $statement->execute();
        }

        /**
         * Verifica si un correo electrónico ya existe en la base de datos.
         *
         */
        public function verificarCorreoExistente($email){
            $sql_statement = "SELECT idUsuario FROM {$this->table} WHERE email = ?";
            $statement = $this->connection->prepare($sql_statement);
            $statement->bind_param("s", $email);
            $statement->execute();
            $statement->store_result();
            
            // Si el número de filas es mayor que 0, el correo ya existe
            return $statement->num_rows > 0;
        }

        /**
         * Obtiene el puntaje total acumulado por un usuario.
         *
         * Salidas: int Puntaje total.
         */
        public function obtenerPuntajeTotal($idUsuario){
            $sql_statement = "SELECT COALESCE(SUM(dj.puntuacion), 0) as puntos_totales
                              FROM `sesion` s
                              LEFT JOIN `detallejuego` dj ON s.iddetallejuego = dj.iddetallejuego
                              WHERE s.idusuario = ?";
            
            $statement = $this->connection->prepare($sql_statement);
            $statement->bind_param("i", $idUsuario);
            $statement->execute();
            $result = $statement->get_result();
            $data = $result->fetch_assoc();
            
            return $data['puntos_totales'];
        }
    }
?>
