<?php

include_once "app/models/SuperusuarioModel.php";
include_once "app/models/UserModel.php"; // Necesario para obtener datos del usuario

class SuperusuarioController {
    private $model;
    private $userModel;

    public function __construct($connection) {
        $this->model = new SuperusuarioModel($connection);
        $this->userModel = new UserModel($connection);
    }

    // Método para mostrar el formulario de inserción de Superusuario
    public function showInsertForm($idUsuario) {
        // Obtener datos del usuario para pre-llenar campos si es necesario
        $usuario = $this->userModel->obtenerUsuarioPorId($idUsuario);
        
        // Verificar si ya tiene un superusuario asignado
        if ($this->model->verificarSuperusuario($idUsuario)) {
            echo "<br>Este usuario ya tiene un Superusuario asignado.";
            // Redirigir a la lista de usuarios
            header("Location: index.php?action=consultar");
            exit();
        }

        if ($usuario) {
            include "app/views/form_superusuario.php";
        } else {
            echo "<br>Usuario no encontrado.";
            header("Location: index.php?action=consultar");
            exit();
        }
    }

    // Método para insertar el Superusuario
    public function insertarSuperusuario() {
        if (isset($_POST['enviar'])) {
            $idUsuario = (int) $_POST['idUsuario'];
            $nom = trim($_POST['nom']);
            $ape = trim($_POST['ape']);
            $fenaci = $_POST['fenaci'];
            $telefono = trim($_POST['telefono']);
            $email = trim($_POST['email']);
            $relacion = trim($_POST['relacion']);
            $contraseña = password_hash($_POST['contraseña'], PASSWORD_BCRYPT);

            // 1. Validar si el correo ya existe en la tabla superusuario
            if ($this->model->verificarCorreoExistenteCuidador($email)) {
                // Redirigir a la lista de usuarios para que el usuario pueda reintentar
                header("Location: index.php?action=consultar&error=" . urlencode("El correo electrónico ya está registrado como Cuidador."));
                exit();
            }

            $insert = $this->model->insertarSuperusuario($idUsuario, $nom, $ape, $fenaci, $telefono, $email, $relacion, $contraseña);

            if ($insert) {
                echo "<br> Superusuario asignado exitosamente.";
            } else {
                echo "<br>Error al asignar Superusuario.";
            }
        }
        // Si se envió el formulario, redirigir a la vista de consulta
        if (isset($_POST['enviar'])) {
            header("Location: index.php?action=consultar");
            exit();
        }
    }

    // Método para mostrar el formulario de login del cuidador
    public function showLoginCuidadorForm() {
        include "app/views/login_cuidador.php";
    }

    // Método para procesar el login del cuidador
    public function loginCuidador() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = $_POST['contraseña'];

            $cuidador = $this->model->loginCuidador($email, $password);

            if ($cuidador) {
                // Inicio de sesión exitoso
                $_SESSION['cuidador_id'] = $cuidador['idSupUsuario'];
                $_SESSION['cuidador_name'] = $cuidador['nom'] . ' ' . $cuidador['ape'];
                $_SESSION['cuidador_email'] = $cuidador['email'];
                $_SESSION['usuario_a_cargo_id'] = $cuidador['idUsuario']; // ID del usuario a cargo
                
                // Redirigir al menú principal
                header("Location: ../../index.php");
                exit();
            } else {
                // Fallo en el inicio de sesión
                $error_message = "Email o contraseña incorrectos para el cuidador.";
                include "app/views/login_cuidador.php";
            }
        } else {
            // Mostrar el formulario si no es POST
            $this->showLoginCuidadorForm();
        }
    }

    // Método para cerrar sesión del cuidador
    public function logoutCuidador() {
        unset($_SESSION['cuidador_id']);
        unset($_SESSION['cuidador_name']);
        unset($_SESSION['cuidador_email']);
        unset($_SESSION['usuario_a_cargo_id']);
        
        // Redirigir al menú principal
        header("Location: ../../index.php");
        exit();
    }
}

?>
