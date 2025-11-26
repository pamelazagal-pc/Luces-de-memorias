<?php

    include_once "app/models/UserModel.php";
    include_once "config/db_connection.php";


    class UserController{
        private $model;

        public function __construct($connection){
            $this -> model = new UserModel($connection);
        }

        //metodo para insert y mostrar en la lista 

        public function insertarUsuario(){

                if(isset($_POST['enviar'])){    
                    $nombre  = trim($_POST['nombre']);
                    $edad  = (int) $_POST['edad'];
                    $fecha  = $_POST['fecha'];
                    $pass  = password_hash($_POST['pass'], PASSWORD_BCRYPT);

                    $insert = $this -> model -> insertarUsuario($nombre, $edad, $fecha, $pass);

                    if($insert){
                        echo "<br> Registro Exitoso";
                    }else{
                        echo "<br>Error en el registro";
                    }



                }
                //cargar el resultado de la vista
                include_once "app/views/form_insert.php";
                }


    
                //metodo para obtener la informacion de la consuolta
                public function consultarUsuarios(){

                $usuarios =  $this -> model -> consultarUsuarios();
                include "app/views/consult.php";

        }
    }