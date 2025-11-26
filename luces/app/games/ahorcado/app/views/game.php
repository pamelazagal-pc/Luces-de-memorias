<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Ahorcado</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>

    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$isAdminLoggedIn = isset($_SESSION["admin_id"]);
?>
<body>
    <div class="min-h-screen flex flex-col">
        <header class="main-header">
            <div class="header-content">
                <div class="header-logo">
                    <span class="material-symbols-outlined">casino</span>
                    <h1 id="header-title">AHORCADO</h1>
                </div>
                <?php if ($isAdminLoggedIn): ?>
                <div class="header-icons">
                    <a href="../../../user_management/index.php?action=insertar" class="material-symbols-outlined" title="Registrar Usuario">person</a>
                    
                    <!-- Botón de Configuración con Menú Desplegable -->
                    <div class="settings-menu-container">
                        <a href="../../word_management/index.php" class="material-symbols-outlined" title="Gestor de Palabras">settings</a>
                        <div id="settings-menu" class="settings-menu" style="display: none;">
                            <a href="../../../../../index.html">
                                <span class="material-symbols-outlined">home</span>
                                Menú Principal
                            </a>
                            <a href="../../../../user_management/index.php">
                                <span class="material-symbols-outlined">group</span>
                                Gestionar Usuarios
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </header>

        <div id="wrapper" class="flex-grow flex flex-col items-center justify-center p-6">
            
            <div class="game-container w-full max-w-xl text-center">
                <h1 class="text-2xl font-bold text-gray-800 mb-2">Juego del Ahorcado</h1>
                <div class="flex justify-between w-full max-w-xs mx-auto mb-6 text-lg font-semibold">
                    <p id="timer-display" class="text-gray-700">Tiempo: 00:00</p>
                    <p id="score-display" class="text-gray-700">Puntuación: 0</p>
                </div>
                <!-- Botón de Regreso -->
                <a href="ahorcadoController.php" class="back-button-lg flex items-center text-gray-600 hover:text-gray-800 transition-colors mb-4 justify-center">
                    <span class="material-symbols-outlined mr-1">arrow_back</span>
                    Regresar a Selección de Dificultad
                </a>
                <!-- Nuevo elemento para la dificultad -->
                <p id="difficulty-display" class="text-lg text-gray-600 mb-6"></p>
        <p id="category-display" class="mb-4">Categoría: <span id="category">Cargando...</span></p>
        <!-- Inyectamos el ID del usuario logueado -->
       <input type="hidden" id="current-user-id" value="<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 32; ?>">       <pre id="hangman-display">
  +---+
  |   |
      |
      |
      |
      |
=========
        </pre>
        <div id="word-display"></div>
        <div id="keyboard"></div>
        <div id="message"></div>
        <button id="restart-button">Jugar de Nuevo</button>
    </div>

    <script>
        // La dificultad se pasa desde el controlador PHP
        const DIFICULTAD = <?php echo json_encode($current_difficulty ?? 1); ?>;
    </script>
    <script src="../models/ahorcadoModel.js"></script>
    <script src="../controllers/ahorcadoController.js"></script>
</body>
</html>
