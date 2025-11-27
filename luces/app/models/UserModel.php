<?php

    class UserModel{
        private $connection;

        //crear el constructor de la clase
        public function __construct($connection){

            $this -> connection = $connection;


        }

        //metodo para insertar u usuario

        public function insertarUsuario($nombre, $edad, $fecha, $pass){
            //logica para las accciones de la base de datos

            $sql_statement = "INSERT INTO lista (nombre, edad, fecha, pass) VALUES (?,?,?,?)";

            //preparar el statement

            $statement = $this -> connection -> prepare($sql_statement);
            $statement -> bind_param("siss", $nombre, $edad, $fecha, $pass);

            return $statement -> execute();

        }
        
        //metodo para consultar usuarios
        public function consultarUsuarios(){
            $sql_statement = "SELECT * FROM lista";

            $result = $this -> connection -> query($sql_statement);

            return $result;

        }



    }