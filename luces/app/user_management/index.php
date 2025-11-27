<?php

    //incluir los controladores y la conexion
    include_once "app/controllers/UserController.php";
    include_once "app/controllers/SuperusuarioController.php";
    include_once "app/controllers/AdminController.php";
    include_once "app/controllers/DiagnosticoController.php";
    include_once "../../app/controllers/BackupController.php";
    include_once "config/db_connection.php"; // Se asume que esta conexión es mysqli

    // Verificar si la conexión falló
    if ($connection->connect_errno) {
        // Si la acción es insertarDiagnostico, devolver un JSON de error
        if (isset($_GET['action']) && $_GET['action'] === 'insertarDiagnostico') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos: ' . $connection->connect_error]);
            exit();
        }
        // Para otras acciones, mostrar el error y detener la ejecución
        die("Conexión fallida: " . $connection->connect_error);
    }

    // Crear el objeto del controlador
    $userController = new UserController($connection);
    $superController = new SuperusuarioController($connection);
    $adminController = new AdminController();
    $diagnosticoController = new DiagnosticoController($connection);
    $backupController = new BackupController($connection);

    //logica para el enrutamiento
    if(isset($_GET['controller'])){
        $controller = $_GET['controller'];
        
        switch($controller){
            case 'Backup':
                if(isset($_GET['action'])){
                    switch($_GET['action']){
                        case 'create':
                            $backupController->createBackup();
                            break;
                        case 'restore':
                            $backupController->restaurarRespaldoDB();
                            break;
                        default:
                            header("Location: index.php?action=consultar&message=" . urlencode("Acción de respaldo no válida."));
                            break;
                    }
                } else {
                    header("Location: index.php?action=consultar&message=" . urlencode("Controlador de Respaldo de Base de Datos."));
                }
                exit();
                break;
            default:
                // Si el controlador no es reconocido, continuar con la lógica de acción normal
                break;
        }
    }
    
    if(isset($_GET['action'])){
        $action = $_GET['action'];

        switch($action){
            case 'login':
                $userController->loginUser();
                break;
            case 'register':
                $userController->registerUser();
                break;
	            case 'logout':
	                $userController->logoutUser();
	                break;
	            
		            // Acciones de Cuidador
		            case 'login_cuidador':
		                $superController->loginCuidador();
		                break;
		            case 'logout_cuidador':
		                $superController->logoutCuidador();
		                break;
		            
		            // Acciones de Administrador
		            case 'login_admin':
		                $adminController->loginAdmin();
		                break;
		            case 'logout_admin':
		                $adminController->logoutAdmin();
		                break;
            
            // Las acciones CRUD se mantienen por si acaso, pero el flujo principal es login/register
            case 'consultar':
                $userController->consultarUsuarios();
                break;
            case 'diagnostico':
                // Asumo que el examen diagnóstico es una vista que se muestra aquí
                // Si no existe, el usuario debe proporcionarla. Por ahora, redirijo al login.
                // Si el usuario ya está logueado, lo redirijo al menú principal.
                if (isset($_SESSION['user_id'])) {
                    header("Location: /proyecto/luces/index.php");
                    exit();
                }
                $userController->showLoginForm();
                break;
            case 'editar':
                if (isset($_GET['id'])) {
                    $userController->showEditForm((int)$_GET['id']);
                }
                break;
            case 'actualizar':
                $userController->actualizarUsuario();
                break;
            case 'asignar_superusuario':
            case 'superusuario_form':
                if (isset($_GET['id'])) {
                    $superController->showInsertForm((int)$_GET['id']);
                }
                break;
            case 'insertar_superusuario':
                $superController->insertarSuperusuario();
                break;
            case 'insertar':
                $userController->showRegisterForm();
                break;
            case 'insertar_diagnostico':
                $diagnosticoController->insertarDiagnostico();
                exit();
                break;
            case 'eliminar':
                if (isset($_GET['id'])) {
                    $userController->eliminarUsuario((int)$_GET['id']);
                }
                break;
            default:
                // Acción por defecto: mostrar el formulario de login
                $userController->showLoginForm();
                break;
        }
    }else{
        // Acción por defecto: mostrar el formulario de login
        $userController->showLoginForm();
    }

?>
