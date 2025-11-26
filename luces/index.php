<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$isCuidadorLoggedIn = isset($_SESSION['cuidador_id']);
$isAdminLoggedIn = isset($_SESSION['admin_id']);

if ($isAdminLoggedIn) {
    $userName = isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Administrador';
} elseif ($isCuidadorLoggedIn) {
    $userName = isset($_SESSION['cuidador_name']) ? htmlspecialchars($_SESSION['cuidador_name']) : 'Cuidador';
} else {
    $userName = isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Usuario';
}
$totalScore = 0;

if ($isLoggedIn) {
    $userId = $_SESSION['user_id'];
    
    // Incluir archivos necesarios
    require_once __DIR__ . '/config/db_connection.php';
    require_once __DIR__ . '/app/user_management/app/models/UserModel.php';
    
    // Asumo que $connection se crea en db_connection.php
    if (isset($connection)) {
        $userModel = new UserModel($connection);
        $totalScore = $userModel->obtenerPuntajeTotal($userId);

    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luces de Memoria - Dashboard</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>

    <link rel="stylesheet" href="public/css/main.css">
</head>
<body>
    <div class="min-h-screen flex flex-col">

        <header class="main-header">
            <div class="header-content">
                <div class="header-logo">
                    <span class="material-symbols-outlined">lightbulb</span>
                    <h1 id="header-title">LUCES DE MEMORIA</h1>
                </div>
                <div class="header-icons">

                    <?php if (!$isLoggedIn && !$isCuidadorLoggedIn && !$isAdminLoggedIn): ?>
                        <div class="auth-buttons">
                            <a href="app/user_management/index.php?action=login" class="auth-button" id="login-button">Inicio de sesión</a>
                            <a href="app/user_management/index.php?action=register" class="auth-button" id="register-button">Registrarse</a>
                        </div>
                    <?php endif; ?>
                    <!-- Botón de Configuración con Menú Desplegable -->
                    <div class="settings-menu-container">
                        <span id="settings-button" class="material-symbols-outlined" title="Configuración">settings</span>
                        <div id="settings-menu" class="settings-menu">
                            <!-- Enlace a Menú Principal -->
                            <a href="index.php">
                                <span class="material-symbols-outlined">home</span>
                                Menú Principal
                                </a>
                            <!-- Enlace a Gestionar Usuarios -->
                            <?php if ($isAdminLoggedIn): ?>
                                <a href="app/user_management/index.php?action=consultar">
                                    <span class="material-symbols-outlined">group</span>
                                    Gestionar Usuarios
                                </a>
                            <?php endif; ?>
                            
                            <!-- Opciones de Inicio de Sesión de Roles -->
                            <?php if (!$isLoggedIn && !$isAdminLoggedIn): ?>
                                <a href="app/user_management/index.php?action=login_cuidador">
                                    <span class="material-symbols-outlined">supervisor_account</span>
                                    Iniciar como Cuidador
                                </a>
                                <a href="app/user_management/index.php?action=login_admin">
                                    <span class="material-symbols-outlined">admin_panel_settings</span>
                                    Iniciar como Administrador
                                </a>
                            <?php endif; ?>
                            
                            <!-- Enlace a Cerrar Sesión-->
                            <?php if ($isLoggedIn && !$isCuidadorLoggedIn && !$isAdminLoggedIn): ?>
                                <a href="app/user_management/index.php?action=logout">
                                    <span class="material-symbols-outlined">logout</span>
                                    Cerrar Sesión
                                </a>
                            <?php elseif ($isCuidadorLoggedIn): ?>
                                <a href="app/user_management/index.php?action=logout_cuidador">
                                    <span class="material-symbols-outlined">logout</span>
                                    Cerrar Sesión (Cuidador)
                                </a>
                            <?php elseif ($isAdminLoggedIn): ?>
                                <a href="app/user_management/index.php?action=logout_admin">
                                    <span class="material-symbols-outlined">logout</span>
                                    Cerrar Sesión (Administrador)
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="main-content">
            
            <!-- Tarjeta de Bienvenida -->
            <div class="welcome-card">
                <div>
                    <h2>Bienvenido de vuelta, <?php echo $userName; ?></h2>
	                    <?php if ($isLoggedIn && !$isCuidadorLoggedIn && !$isAdminLoggedIn): ?>
	                        <p>Puntaje Total: <span class="font-bold text-lg text-blue-600"><?php echo number_format($totalScore, 0); ?></span> puntos</p>
	                    <?php elseif ($isCuidadorLoggedIn): ?>
	                        <p>Modo Cuidador: Supervisando a su usuario.</p>
	                    <?php elseif ($isAdminLoggedIn): ?>
	                        <p>Modo Administrador: Gestión del sistema.</p>
	                    <?php else: ?>
	                        <p>¿Qué haremos hoy?</p>
	                    <?php endif; ?>
                </div>
                <span class="welcome-emoji" role="img" aria-label="Emoji sonriente">😊</span>
            </div>

            <p class="selection-title">¡Elige uno!</p>

            <div class="options-grid">
                
                <!-- Opción 1: Juegos -->
                <a href="app/controllers/gameController.php" class="card-menu">
                    <div class="card-icon-container">
                        <span class="material-symbols-outlined">stadia_controller</span>
                    </div>
                    <p>Juegos</p>
                </a>

                <!-- Opción 2: Leer -->
                <a href="app/multimedia/lectura/index.php" class="card-menu">
                    <div class="card-icon-container">
                        <span class="material-symbols-outlined">book</span>
                    </div>
                    <p>Leer</p>
                </a>

                <!-- Opción 3: Música -->
                <a href="app/multimedia/musica/index.php" class="card-menu">
                    <div class="card-icon-container">
                        <span class="material-symbols-outlined">music_note</span>
                    </div>
                    <p>Música</p>
                </a>

	                <!-- Opción 4: Mi Avance -->
	                <?php if (!$isAdminLoggedIn): ?>
	                    <?php
	                        $reporte_url = '#';
	                        if ($isLoggedIn) {
	                            // Usuario normal: genera su propio reporte
	                            $reporte_url = 'app/user_management/app/controllers/reportController.php?id=' . $userId;
	                        } elseif ($isCuidadorLoggedIn && isset($_SESSION['usuario_a_cargo_id'])) {
	                            // Cuidador: genera el reporte del usuario a su cargo
	                            $reporte_url = 'app/user_management/app/controllers/reportController.php?id=' . $_SESSION['usuario_a_cargo_id'];
	                        }
	                    ?>
	                    <a href="<?php echo $reporte_url; ?>" class="card-menu">
	                        <div class="card-icon-container">
	                            <span class="material-symbols-outlined">monitoring</span>
	                        </div>
	                        <p>Mi Avance</p>
	                    </a>
	                <?php endif; ?>
            </div>
        </main>

        <!-- Footer -->
        <footer class="main-footer">
            <div class="footer-content">
                Derechos Reservados © 2024 LUCES DE MEMORIA
            </div>
        </footer>
    </div>
    <script>
        document.getElementById('settings-button').addEventListener('click', function() {
            document.getElementById('settings-menu').classList.toggle('active');
        });

        // Cerrar el menú si se hace clic fuera de él
        document.addEventListener('click', function(event) {
            const settingsButton = document.getElementById('settings-button');
            const settingsMenu = document.getElementById('settings-menu');
            if (!settingsButton.contains(event.target) && !settingsMenu.contains(event.target)) {
                settingsMenu.classList.remove('active');
            }
        });
    </script>
</body>
</html>
