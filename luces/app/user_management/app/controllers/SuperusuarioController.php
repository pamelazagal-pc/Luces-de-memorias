<?php

include_once "app/models/SuperusuarioModel.php";
include_once "app/models/UserModel.php"; // Necesario para obtener datos del usuario

class SuperusuarioController {
    private $model;
    private $userModel;

    /**
     * Constructor de la clase SuperusuarioController.
     * Inicializa los modelos de Superusuario y Usuario.
     *
     * Parametros: mysqli $connection Objeto de conexión a la base de datos.
     * Regresos: void
     */
    public function __construct($connection) {
        $this->model = new SuperusuarioModel($connection);
        $this->userModel = new UserModel($connection);
    }

    /**
     * Muestra el formulario para asignar un Superusuario (Cuidador) a un usuario.
     *
     * Parametros: int $idUsuario ID del usuario al que se le asignará el Superusuario.
     * Regresos: void Incluye la vista 'form_superusuario.php' o redirige a la consulta de usuarios.
     * Salidas: array $usuario Datos del usuario para pre-llenar el formulario.
     */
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

    /**
     * Procesa la inserción de un nuevo Superusuario (Cuidador) y lo asocia a un usuario.
     *
     * Parametros: void Utiliza la variable superglobal $_POST.
     * Entradas: int $_POST['idUsuario'] ID del usuario a asociar.
     * Entradas: string $_POST['nom'] Nombre del Superusuario.
     * Entradas: string $_POST['ape'] Apellido del Superusuario.
     * Entradas: string $_POST['fenaci'] Fecha de nacimiento del Superusuario.
     * Entradas: string $_POST['telefono'] Teléfono del Superusuario.
     * Entradas: string $_POST['email'] Correo electrónico del Superusuario.
     * Entradas: string $_POST['relacion'] Relación con el usuario.
     * Entradas: string $_POST['contraseña'] Contraseña del Superusuario (se hashea).
     * Regresos: void Redirige a la consulta de usuarios con un mensaje de éxito o error.
     */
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

    /**
     * Muestra el formulario de inicio de sesión para el Cuidador (Superusuario).
     *
     * Parametros: void No recibe parámetros.
     * Regresos: void Incluye la vista 'login_cuidador.php'.
     */
    public function showLoginCuidadorForm() {
        include "app/views/login_cuidador.php";
    }

    /**
     * Procesa el intento de inicio de sesión del Cuidador (Superusuario).
     *
     * Parametros: void Utiliza las variables superglobales $_SERVER y $_POST.
     * Entradas: string $_POST['email'] Correo electrónico del Cuidador.
     * Entradas: string $_POST['contraseña'] Contraseña del Cuidador.
     * Regresos: void Redirige a '../../index.php' en caso de éxito, o incluye 'login_cuidador.php' con un mensaje de error.
     * Salidas: array $_SESSION['cuidador_id'] ID del Superusuario.
     * Salidas: array $_SESSION['usuario_a_cargo_id'] ID del usuario a cargo del Superusuario.
     */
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

    /**
     * Cierra la sesión del Cuidador (Superusuario).
     *
     * Parametros: void Utiliza la variable superglobal $_SESSION.
     * Regresos: void Redirige a '../../index.php'.
     */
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
