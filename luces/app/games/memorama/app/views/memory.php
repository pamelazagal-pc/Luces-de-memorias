<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Juego de Memoria</title>
    <input type="hidden" id="current-user-id" value="<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 32; ?>">
    
    <!-- Configuración de Tailwind CSS (Mantener por ahora) -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    
    <!-- CSS del Juego de Memoria (Estructural) -->
    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
    <div class="min-h-screen flex flex-col">
        <!-- Barra de Navegación Superior (Consistente) -->
        <header class="main-header">
            <div class="header-content">
                <div class="header-logo">
                    <span class="material-symbols-outlined">memory</span>
                    <h1 id="header-title">MEMORAMA</h1>
                </div>
            </div>
        </header>

        <div id="wrapper">
            
            <!-- Botón de Regreso -->
            <a href="../../../../controllers/gameController.php" class="back-button">
                <span class="material-symbols-outlined">arrow_back</span>
                Regresar al Menú
            </a>

            <h1 class="page-title">Juego de Memoria</h1>
            
            <!-- Área de Configuración de Dificultad -->
            <div class="config-area" id="config-area">
                <p class="config-text">
                    Selecciona la dificultad para comenzar:
                </p>
                <div class="difficulty-buttons-container">
                    <!-- FÁCIL: Morado muy suave (primary/50) -->
                    <button id="easy-button" data-difficulty="easy" class="difficulty-button">
                        Fácil (8 Pares)
                    </button>
                    <!-- MEDIO: Morado principal (primary) -->
                    <button id="medium-button" data-difficulty="medium" class="difficulty-button">
                        Medio (12 Pares)
                    </button>
                    <!-- DIFÍCIL: Morado un poco más oscuro (primary/80) -->
                    <button id="hard-button" data-difficulty="hard" class="difficulty-button">
                        Difícil (16 Pares)
                    </button>
                </div>
            </div>

            <!-- Área de Juego (Oculta al inicio) -->
            <div id="game-area" class="game-area">
                <!-- Contenedor para el estado del juego -->
                <div class="game-status-container">
                    <p>
                        Tiempo: <span id="timer-display">00:00</span>
                    </p>
                    <p>
                        Pares Encontrados: <span id="matched-pairs">0</span> / <span id="total-pairs">0</span>
                    </p>
                    <p>
                        Movimientos: <span id="moves">0</span>
                    </p>
                </div>
                
                <!-- Botón de Reinicio con estilo Tailwind -->
                <button id="restart-button" class="restart-button">
                    Cambiar Dificultad
                </button>
                
                <!-- Tablero de juego -->
                <div id="game">
                    <!-- Las cartas se generarán aquí por JavaScript -->
                </div>
            </div>
        </div>
        
        <!-- Enlaces a los archivos JavaScript -->
        <script src="../../app/models/memoryModel.js"></script>
        <script src="../../app/controllers/memoryController.js"></script>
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
