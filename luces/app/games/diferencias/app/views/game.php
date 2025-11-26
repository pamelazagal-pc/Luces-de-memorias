<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuentra las Diferencias</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>

    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
    <div class="min-h-screen flex flex-col">
        <header class="main-header">
            <div class="header-content">
                <div class="header-logo">
                    <span class="material-symbols-outlined">compare_arrows</span>
                    <h1 id="header-title">DIFERENCIAS</h1>
                </div>
            </div>
        </header>

        <div id="wrapper">
            
            <!-- Botón de Regreso -->
            <a href="../../../../controllers/gameController.php" class="back-button">
                <span class="material-symbols-outlined">arrow_back</span>
                Regresar al Menú
            </a>

            <h1 class="page-title">Encuentra las Diferencias</h1>
            <!-- Inyectamos el ID del usuario logueado -->
            <input type="hidden" id="current-user-id" value="<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 32; ?>">

            <!-- Área de Configuración de Dificultad -->
            <div class="config-area" id="config-area">
                <p class="config-text">
                    Selecciona la dificultad para comenzar:
                </p>
                <div class="difficulty-buttons-container">
                    <!-- FÁCIL -->
                    <button id="easy-button" data-difficulty="easy" class="difficulty-button">
                        Fácil 
                    </button>
                    <!-- MEDIO -->
                    <button id="medium-button" data-difficulty="medium" class="difficulty-button">
                        Medio 
                    </button>
                    <!-- DIFÍCIL -->
                    <button id="hard-button" data-difficulty="hard" class="difficulty-button">
                        Difícil 
                    </button>
                </div>
            </div>

            <!-- Área de Juego (Oculta al inicio) -->
            <div id="game-area" class="game-area">
                <!-- Contenedor de Estado: Tiempo y Conteo -->
                <div class="game-status-container">
                    <p>
                        Tiempo Transcurrido: <span id="time-display">00:00</span>
                    </p>
                </div>
                
                <!-- Contenedor de Imágenes -->
                <div class="image-grid">
                    <!-- Imagen Izquierda (Base) -->
                    <div class="image-container">
                        <img id="image-left" src="" alt="Imagen Base">
                    </div>
                    <!-- Imagen Derecha (Con Diferencias) -->
                    <div class="image-container">
                        <img id="image-right" src="" alt="Imagen con Diferencias">
                    </div>
                </div>

                <!-- Controles de Envío -->
                <div class="submit-controls">
                    <label for="user-count">
                        ¿Cuántas diferencias encontraste?
                    </label>
                    <input type="number" id="user-count" min="0" value="0">
                    
                    <button id="submit-count-button" class="submit-button">
                        <span>Verificar Resultado</span>
                    </button>
                </div>

                <div class="flex px-4 py-3 justify-center">
                    <button id="restart-game-button" class="restart-button-bottom">
                        Cambiar Dificultad
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Enlaces a los archivos JavaScript -->
        <script src="../../app/models/gameModel.js"></script>
        <script src="../../app/controllers/gameController.js"></script>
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
