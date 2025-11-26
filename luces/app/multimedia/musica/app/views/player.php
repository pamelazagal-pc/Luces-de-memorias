<?php
// Credenciales de usuario para la bienvenida
$userName = isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Usuario';

// Obtener el ID del video de YouTube
$video_id = $_GET['v'] ?? '0UN_HbOTTcI'; // ID por defecto si no se proporciona
$embed_url = "https://www.youtube.com/embed/{$video_id}?autoplay=1&loop=1&playlist={$video_id}";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reproductor de Música</title>
    
    <!-- Importación de Iconos de Google -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    
    <link rel="stylesheet" href="../../../public/css/main.css">
    
    <style>
        /* Estilos específicos para esta vista */
        .video-container {
            position: relative;
            width: 80%;
            max-width: 800px;
            padding-bottom: 45%; 
            height: 0;
            margin: 20px auto;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            overflow: hidden;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }
    </style>
</head>
<body>
    <div class="min-h-screen flex flex-col">
        <!-- Barra de Navegación Superior (Consistente) -->
        <header class="main-header">
            <div class="header-content">
                <div class="header-logo">
                    <span class="material-symbols-outlined">play_circle</span>
                    <h1 id="header-title">REPRODUCTOR DE MÚSICA</h1>
                </div>
                <div class="header-icons">
                    <a href="index.php" class="material-symbols-outlined" title="Volver a la Selección">arrow_back</a>
                    <a href="../../../index.php" class="material-symbols-outlined" title="Menú Principal">home</a>
                </div>
            </div>
        </header>

        <main class="main-content">
            <div class="welcome-card">
                <h2>Reproduciendo para <?php echo $userName; ?></h2>
                <p>Disfruta de tu selección.</p>
            </div>

            <div class="video-container">
                <iframe 
                    src="<?php echo htmlspecialchars($embed_url); ?>" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        </main>

        <!-- Footer (Consistente) -->
        <footer class="main-footer">
            <div class="footer-content">
                Derechos Reservados © 2024 LUCES DE MEMORIA
            </div>
        </footer>
    </div>
</body>
</html>
