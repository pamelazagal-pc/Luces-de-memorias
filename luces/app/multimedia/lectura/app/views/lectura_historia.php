<?php 
    // La variable $historia viene del LecturaController
    if (!isset($historia)) {
        $historia = ['titulo' => 'Historia no encontrada', 'contenido' => 'Lo sentimos, la historia que buscas no existe.', 'imagen' => ''];
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $historia['titulo']; ?> - Lectura</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>

    <link rel="stylesheet" href="/proyecto/luces/public/css/main.css">
    <link rel="stylesheet" href="../../public/css/styles.css">
</head>
<body>
    <div class="main-container">
        <!-- Barra Superior (Replicando el estilo del proyecto) -->
        <header class="top-bar">
            <div class="logo-section">
                <span class="material-symbols-outlined">lightbulb</span>
                <span class="app-title">LUCES DE MEMORIA</span>
                <span class="page-title">LECTURA</span>
            </div>
            <div class="user-section">
                <!-- Enlace al Menú Principal (Ruta absoluta) -->
                <a href="/proyecto/luces/index.php" class="material-symbols-outlined" title="Menú Principal">home</a>
                <span class="material-symbols-outlined">person</span>
                <span class="material-symbols-outlined">settings</span>
            </div>
        </header>

        <div class="content-area">
            <div class="story-container">
                <h1><?php echo $historia['titulo']; ?></h1>
                <?php if (!empty($historia['imagen'])): ?>
                    <img src="<?php echo $historia['imagen']; ?>" alt="<?php echo $historia['titulo']; ?>" class="story-image">
                <?php endif; ?>
	<div class="story-content">
	                    <?php echo $historia['contenido']; ?>
	                </div>
	                <a href="index.php?action=selection" class="back-link">
                    <span class="material-symbols-outlined">arrow_back</span>
                    Volver a la Selección de Historias
                </a>
            </div>
        </div>

        <!-- Footer (Replicando el estilo del proyecto) -->
        <footer class="bottom-bar">
            <p>Derechos Reservados © 2024 Luces de Memoria. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>
