<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Juego de Anagrama</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>

    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$isAdminLoggedIn = isset($_SESSION['admin_id']);
?>
<body>
    <div class="min-h-screen flex flex-col">
        <header class="main-header">
            <div class="header-content">
                <div class="header-logo">
                    <span class="material-symbols-outlined">sort_by_alpha</span>
                    <h1 id="header-title">ANAGRAMA</h1>
            </div>
            <?php if ($isAdminLoggedIn): ?>
            <div class="header-icons">
                <span id="settings-button" class="material-symbols-outlined" title="Configuración">settings</span>
            </div>
            <?php endif; ?>
        </header>


                <div id="wrapper" class="flex-grow flex flex-col items-center justify-center p-6 relative">
            
            
                <!-- Botón de Regreso -->
            <a href="anagramaController.php" class="back-button absolute top-24 left-10 flex items-center text-gray-600 hover:text-gray-800 transition-colors">
                <span class="material-symbols-outlined mr-1">arrow_back</span>
                Regresar al Menú
            </a>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Juego de Anagrama</h2>
            <div class="flex justify-between w-full max-w-xl mb-6 text-lg font-semibold">
                <p id="timer-display" class="text-gray-700">Tiempo: 00:00</p>
            </div>

            <!-- dificultad actual para que el JS la pueda leer -->
            <input type="hidden" id="current-difficulty" value="<?php echo $current_difficulty; ?>">
            <!--ID del usuario logueado -->
            <input type="hidden" id="current-user-id" value="<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 32; ?>">

            <div class="anagrama-container bg-white p-10 rounded-xl shadow-2xl w-full max-w-xl text-center">
                <p class="hint-text text-lg text-gray-600 mb-4" id="hint">Pista: ...</p>
                <h1 id="scrambled-word" class="text-5xl font-extrabold text-purple-600 mb-8 tracking-widest">CARGANDO...</h1>
                
                <div class="input-area flex justify-center gap-4 mb-6">
                    <input type="text" id="answer-input" placeholder="Escribe tu respuesta aquí" class="p-3 border border-gray-300 rounded-lg w-2/3 text-lg uppercase focus:ring-purple-500 focus:border-purple-500" autocomplete="off">
                    <button id="check-button" class="bg-purple-500 hover:bg-purple-600 text-white font-bold py-3 px-6 rounded-lg transition-colors shadow-md">Verificar</button>
                </div>
                
                <p id="message" class="text-xl font-semibold text-green-600 min-h-[30px]"></p>
                
                <button id="next-button" style="display: none;" class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-6 rounded-lg transition-colors shadow-md mt-4">Siguiente Palabra</button>
            </div>
        </div>

    </div>

    <!-- Scripts del juego -->
    <script src="/proyecto/luces/app/games/anagrama/app/models/anagramaModel.js"></script>
    <script src="/proyecto/luces/app/games/anagrama/app/controllers/anagramaController.js"></script>
</body>
</html>
