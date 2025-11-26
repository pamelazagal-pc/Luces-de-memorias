<?php

class AdminController {
    
    // Credenciales fijas del administrador
    private const ADMIN_EMAIL = "adiministraciongmail.com";
    // Contraseña en texto plano para el administrador (según solicitud del usuario)
    private const ADMIN_PASSWORD = 'admin';

    /**
     * Constructor de la clase AdminController.
     *
     * Parametros: void No recibe parámetros.
     * Salidas: void No retorna valor.
     */
    public function __construct() {
        // No se necesita conexión a la base de datos para este controlador
    }

    /**
     * Muestra el formulario de inicio de sesión para el administrador.
     *
     * Parametros: void No recibe parámetros.
     * Salidas: void Incluye la vista 'login_admin.php'.
     */
    public function showLoginAdminForm() {
        include "app/views/login_admin.php";
    }

    /**
     * Procesa el intento de inicio de sesión del administrador.
     *
     * Parametros: void Utiliza las variables superglobales $_SERVER y $_POST.
     * Entradas: string $_POST['email'] Correo electrónico ingresado.
     * Entradas: string $_POST['contraseña'] Contraseña ingresada.
     * Salidas: void Redirige a '../../index.php' en caso de éxito, o incluye 'login_admin.php' con un mensaje de error.
     */
    public function loginAdmin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = $_POST['contraseña'];

            // 1. Verificar el email
            if ($email !== self::ADMIN_EMAIL) {
                $error_message = "Email o contraseña incorrectos.";
                include "app/views/login_admin.php";
                return;
            }

            // 2. Verificar la contraseña en texto plano
            if ($password === self::ADMIN_PASSWORD) {
                // Inicio de sesión exitoso
                $_SESSION['admin_id'] = 1; // ID fijo para el administrador
                $_SESSION['admin_name'] = "Administrador";
                $_SESSION['admin_email'] = self::ADMIN_EMAIL;
                
                // Redirigir al menú principal
                header("Location: ../../index.php");
                exit();
            } else {
                // Fallo en el inicio de sesión
                $error_message = "Email o contraseña incorrectos.";
                include "app/views/login_admin.php";
                return;
            }
        } else {
            // Mostrar el formulario si no es POST
            $this->showLoginAdminForm();
        }
    }

    /**
     * Cierra la sesión del administrador.
     *
     *  void Utiliza la variable superglobal $_SESSION.
     * Salidas: void Redirige a '../../index.php'.
     */
    public function logoutAdmin() {
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_name']);
        unset($_SESSION['admin_email']);
        
        // Redirigir al menú principal
        header("Location: ../../index.php");
        exit();
    }
}
?>
