<?php

//incluir el modelo y la base de datos
    include_once "app/models/UserModel.php";
    include_once "app/models/SessionModel.php"; // Incluir el nuevo modelo de sesión
    // No se incluye db_connection.php aquí, se asume que el index lo hace

//crear la clase del controlador

class UserController{
    private $model;
    private $sessionModel; // Nuevo modelo de sesión

    //constructor para el objeto del modelo

    public function __construct($connection){
        $this -> model = new UserModel($connection);
        $this -> sessionModel = new SessionModel($connection); // Inicializar el modelo de sesión
        // Iniciar sesión si no está iniciada
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    // --- VISTAS ---

    //metodo para mostrar el formulario de login
    public function showLoginForm(){
        include_once "app/views/login.php";
    }

    //metodo para mostrar el formulario de registro
    public function showRegisterForm(){
        include_once "app/views/register.php";
    }

    // --- LÓGICA DE AUTENTICACIÓN ---

    //metodo para registrar un usuario
    public function registerUser(){
        if(isset($_POST['enviar'])){    
            $nombre  = trim($_POST['nombre']);
            $apellidos  = trim($_POST['apellidos']);
            $fechaNac  = $_POST['fechaNac'];
            $email  = trim($_POST['email']);
            $password  = trim($_POST['password']);

            // 1. Verificar si el correo ya existe
            if ($this->model->verificarCorreoExistente($email)) {
                header("Location: index.php?action=register&error=El correo electrónico ya está registrado. Por favor, usa otro.");
                exit();
            }

            // 2. Intentar registrar al usuario
            $insert = $this -> model -> registrarUsuario($nombre, $apellidos, $fechaNac, $email, $password);

            if($insert){
                // Obtener el ID y nombre del usuario recién registrado para iniciar sesión
                $user = $this->model->login($email, $password); // Reutilizar la lógica de login para obtener datos

                if ($user) {
                    $_SESSION['user_id'] = $user['idUsuario'];
                    $_SESSION['user_name'] = $user['nombre'];
                    
                    // REGISTRAR SESIÓN DESPUÉS DEL REGISTRO EXITOSO
                    $this->sessionModel->insertSession($user['idUsuario']);

                    // Redirigir al examen diagnóstico.
                    header("Location: diagnostico.php");
                    exit();
                } else {
                    // Fallo al iniciar sesión después del registro (error grave)
                    header("Location: index.php?action=register&error=Registro exitoso, pero fallo al iniciar sesión.");
                    exit();
                }
            }else{
                // Redirigir a registro con mensaje de error
                header("Location: index.php?action=register&error=Error en el registro. Intenta con otro email.");
                exit();
            }
        }
        // Si no es POST, mostrar el formulario
        $this->showRegisterForm();
    }

    //metodo para iniciar sesión
    public function loginUser(){
        if(isset($_POST['enviar'])){
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            $user = $this->model->login($email, $password);

            if ($user) {
                // Inicio de sesión exitoso
                $_SESSION['user_id'] = $user['idUsuario'];
                $_SESSION['user_name'] = $user['nombre'];
                
                // REGISTRAR SESIÓN DESPUÉS DEL INICIO DE SESIÓN EXITOSO
                $this->sessionModel->insertSession($user['idUsuario']);

                // Redirigir al menú principal
                header("Location: /proyecto/luces/index.php");
                exit();
            } else {
                // Error de credenciales
                header("Location: index.php?action=login&error=Email o contraseña incorrectos.");
                exit();
            }
        }
        // Si no es POST, mostrar el formulario
        $this->showLoginForm();
    }

    //metodo para cerrar sesión
    public function logoutUser(){
        session_unset();
        session_destroy();
        // Redirigir a la página de inicio de sesión
        header("Location: index.php?action=login");
        exit();
    }

    // --- FUNCIONES CRUD (Mantenidas por si acaso, pero no usadas en el flujo de autenticación) ---

    //metodo para obtener la informacion de la consulta
    public function consultarUsuarios(){

      $usuarios =  $this -> model -> consultarUsuarios();

      include "app/views/consult.php";

    }

    //metodo para mostrar el formulario de edición
    public function showEditForm($idUsuario){
        $usuario = $this->model->obtenerUsuarioPorId($idUsuario);
        if ($usuario) {
            include "app/views/form_edit.php";
        } else {
            echo "<br>Usuario no encontrado";
            $this->consultarUsuarios();
        }
    }

    //metodo para actualizar un usuario
    public function actualizarUsuario(){
        if(isset($_POST['actualizar'])){
            $idUsuario = (int) $_POST['idUsuario'];
            $nombre  = trim($_POST['nombre']);
            $apellidos  = trim($_POST['apellidos']);
            $fechaNac  = $_POST['fechaNac'];
            $email  = trim($_POST['email']);
            $contraseña = null;

            if (!empty($_POST['contraseña'])) {
                // Hashear la nueva contraseña antes de enviarla al modelo
                $contraseña  = password_hash(trim($_POST['contraseña']), PASSWORD_DEFAULT);
            }

            $update = $this->model->actualizarUsuario($idUsuario, $nombre, $apellidos, $fechaNac, $email, $contraseña);

            if($update){
                echo "<br> Actualización Exitosa";
            }else{
                echo "<br>Error en la actualización";
            }
        }
        $this->consultarUsuarios();
    }

    //metodo para eliminar un usuario
    public function eliminarUsuario($idUsuario){
        $delete = $this->model->eliminarUsuario($idUsuario);

        if($delete){
            echo "<br> Eliminación Exitosa";
        }else{
            echo "<br>Error al eliminar";
        }
        $this->consultarUsuarios();
    }

}
?>
