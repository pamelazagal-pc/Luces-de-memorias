<?php
session_start();
// Si el usuario no está logueado, el ID de usuario será 'null' para que el JS lo maneje.
$idUsuario = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 'null';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnóstico de Nivel - Luces de Memoria</title>
    
    <!-- Configuración de Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    
	    <link rel="stylesheet" href="../../public/css/main.css">
</head>
<body>
    <div class="min-h-screen flex flex-col">
        <!-- Barra de Navegación Superior (Simplificada para el diagnóstico) -->
        <header class="main-header">
            <div class="header-content">
                <div class="header-logo">
                    <span class="material-symbols-outlined">lightbulb</span>
                    <h1 id="header-title">LUCES DE MEMORIA</h1>
                </div>
            </div>
        </header>

        <main class="main-content flex-grow flex items-center justify-center p-4">
            
            <!-- Contenedor del Formulario de Diagnóstico -->
            <div class="bg-white rounded-lg shadow-xl p-8 max-w-lg w-full">
                <h3 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-2">Diagnóstico de Nivel</h3>
                <p class="text-gray-600 mb-6">Responde las siguientes preguntas en una escala del 1 (Bajo) al 5 (Alto) para determinar tu nivel de juego recomendado.</p>
                
                <form id="diagnostico-form" method="POST" action="index.php?action=insertarDiagnostico">
                    <!-- El contenido de las preguntas será inyectado por diagnostico.js -->
                    <input type="hidden" name="idUsuario" value="<?php echo $idUsuario; ?>">
                        <div id="preguntas-container">
                        <p class="text-center text-gray-500">Cargando preguntas...</p>
                    </div>
                    
                    <div class="flex justify-end mt-6">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Ver mi Nivel y Continuar
                        </button>
                    </div>
                </form>
            </div>

        </main>

        <!-- Footer (Consistente) -->
        <footer class="main-footer">
            <div class="footer-content">
                Derechos Reservados © 2024 LUCES DE MEMORIA
            </div>
        </footer>
    </div>
    
	    <!-- Script de Diagnóstico -->
	    <script>
	        const ID_USUARIO = <?php echo $idUsuario; ?>;
	    </script>
	    <script src="public/js/diagnostico.js"></script>
	</body>
</html>
