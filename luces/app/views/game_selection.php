<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú de Juegos</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    
    <!-- Configuración de colores del tema (Morado: #bb98de) -->
    <script>tailwind.config = {darkMode: "class", theme: {extend: {colors: {primary: "#bb98de", "background-light": "#f7f6f8", "background-dark": "#19141e"}, fontFamily: {display: "Plus Jakarta Sans"}, borderRadius: {DEFAULT: "0.5rem", lg: "1rem", xl: "1.5rem", full: "9999px"}}}};</script>

    <style>
        .game-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(187, 152, 222, 0.3), 0 4px 6px -2px rgba(187, 152, 222, 0.1);
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark">
    <div class="min-h-screen flex flex-col">
        <!-- Barra de Navegación Superior (Consistente) -->
        <header class="bg-primary p-4 shadow-lg sticky top-0 z-10">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <span class="material-symbols-outlined text-white text-2xl">stadia_controller</span>
                    <h1 class="text-xl font-bold text-white" id="header-title">JUEGOS</h1>
                </div>
            </div>
        </header>

        <main class="flex-grow max-w-3xl mx-auto w-full p-6">
            
            <!-- Botón de Regreso -->
            <!-- Asumiendo que el botón de regreso debe ir a la página principal o anterior del proyecto luces -->
            <a href="../../index.php" class="flex items-center text-primary font-bold text-lg mb-6 hover:text-primary/80 transition-colors">
                <span class="material-symbols-outlined mr-2 text-3xl">arrow_back</span>
                Regresar
            </a>

            <h2 class="text-3xl font-bold text-[#140d1b] dark:text-white mb-6">Elige un Juego</h2>

            <div class="space-y-4">
                
                <!-- Juego 1: Anagrama -->
                <!-- El enlace debe apuntar al controlador con la acción correspondiente -->
                <a href="gameController.php?action=anagrama" class="game-card block p-4 bg-white dark:bg-[#140d1b] rounded-xl shadow-md transition-all duration-300 border border-transparent hover:border-primary/50">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary text-3xl">sort_by_alpha</span>
                        </div>
                        <div>
                            <p class="text-xl font-semibold text-[#140d1b] dark:text-white">Anagrama</p>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">¿Podrás acomodar correctamente las letras?</p>
                        </div>
                    </div>
                </a>

                <!-- Juego 2: Ahorcado -->
                <!-- El enlace debe apuntar al controlador con la acción correspondiente -->
                <a href="gameController.php?action=ahorcado" class="game-card block p-4 bg-white dark:bg-[#140d1b] rounded-xl shadow-md transition-all duration-300 border border-transparent hover:border-primary/50">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary text-3xl">gavel</span>
                        </div>
                        <div>
                            <p class="text-xl font-semibold text-[#140d1b] dark:text-white">Ahorcado</p>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">¡Adivinemos la palabra!</p>
                        </div>
                    </div>
                </a>

                <!-- Juego 3: Memorama (memorama) -->
                <!-- El enlace debe apuntar al controlador con la acción correspondiente -->
                <a href="../controllers/gameController.php?action=memorama" class="game-card block p-4 bg-white dark:bg-[#140d1b] rounded-xl shadow-md transition-all duration-300 border border-transparent hover:border-primary/50">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary text-3xl">style</span>
                        </div>
                        <div>
                            <p class="text-xl font-semibold text-[#140d1b] dark:text-white">Memorama</p>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">¿Podrás encontrar los pares?</p>
                        </div>
                    </div>
                </a>

                <!-- Juego 4: Diferencias (diferencias) -->
                <!-- El enlace debe apuntar al controlador con la acción correspondiente -->
                <a href="gameController.php?action=diferencias" class="game-card block p-4 bg-white dark:bg-[#140d1b] rounded-xl shadow-md transition-all duration-300 border border-transparent hover:border-primary/50">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary text-3xl">compare_arrows</span>
                        </div>
                        <div>
                            <p class="text-xl font-semibold text-[#140d1b] dark:text-white">Encuentra las Diferencias</p>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">A buscar las diferencias escondidas.</p>
                        </div>
                    </div>
                </a>
            </div>
        </main>

        <!-- Footer (Consistente) -->
        <footer class="bg-primary p-4 mt-8">
            <div class="max-w-7xl mx-auto text-white text-center text-xs">
                Derechos Reservados © 2024 LUCES DE MEMORIA
            </div>
        </footer>
    </div>
</body>
</html>
