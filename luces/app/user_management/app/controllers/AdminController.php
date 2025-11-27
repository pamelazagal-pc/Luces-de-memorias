<?php

class AdminController {
    
    // Credenciales fijas del administrador
    private const ADMIN_EMAIL = "adiministracion@gmail.com";
    // Contraseña en texto plano para el administrador (según solicitud del usuario)
    private const ADMIN_PASSWORD = 'admin';

    public function __construct() {
        // No se necesita conexión a la base de datos para este controlador
    }

    // Método para mostrar el formulario de login del administrador
    public function showLoginAdminForm() {
        include "app/views/login_admin.php";
    }

    // Método para procesar el login del administrador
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

    // Método para cerrar sesión del administrador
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
