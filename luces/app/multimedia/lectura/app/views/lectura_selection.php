<?php 
    // La variable $historias debe ser proporcionada por el controlador (LecturaController)
    if (!isset($historias)) {
        $historias = [];
    }
?>
<!DOCTYPE html>
<html lang="es">
	<head>
	    <meta charset="UTF-8">
	    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	    <title>Lectura - Luces de Memoria</title>
	    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
	    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">    <link rel="stylesheet" href="/proyecto/luces/public/css/main.css">

    <link rel="stylesheet" href="/proyecto/luces/app/multimedia/lectura/public/css/styles.css">
</head>
<body>
    <div class="main-container">

	    <header class="main-header">
	        <div class="logo-section">
                <span class="material-symbols-outlined">lightbulb</span>
	            <span class="app-title">LUCES DE MEMORIA LECTURA</span>
	        </div>
            <div class="user-section">
		        <a href="/proyecto/luces/index.php" class="material-symbols-outlined" title="Menú Principal">home</a>
		        <span class="material-symbols-outlined">person</span>
                <span class="material-symbols-outlined">settings</span>
            </div>
	    </header>

        <div class="content-area">
            <div class="page-header">

                <a href="/proyecto/luces/index.php" class="back-link">
                    <span class="material-symbols-outlined">arrow_back</span>
                    Regresar
                </a>

                <h2>Elige una historia para leer</h2>
            </div>

            <div class="story-grid">
                <?php foreach ($historias as $historia): ?>
	                <div class="story-card">
                    <!-- La ruta de la imagen es relativa a la ubicación del controlador que sirve la vista -->
                        <img src="/proyecto/luces/app/multimedia/lectura/public/media/img/<?php echo $historia['imagen']; ?>" alt="<?php echo $historia['titulo']; ?>" style="width: 100%; height: 200px; object-fit: cover; border-top-left-radius: 15px; border-top-right-radius: 15px;">
                        <div class="story-card-content">
                            <h3><?php echo $historia['titulo']; ?></h3>
                            <p><?php echo $historia['resumen']; ?></p>
                        </div>
                        <div class="action-buttons">
                            <a href="/proyecto/luces/app/multimedia/lectura/public/media/<?php echo $historia['html']; ?>" target="_blank" class="action-button button-view">
                                <span class="material-symbols-outlined">visibility</span> Ver en línea
                            </a>
                            <a href="/proyecto/luces/app/multimedia/lectura/public/media/pdf/<?php echo $historia['pdf']; ?>" download class="action-button button-download">
                                <span class="material-symbols-outlined">download</span> Descargar PDF
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
	    <footer class="main-footer">
		    <p>Derechos Reservados © 2024 Luces de Memoria. All rights reserved.</p>
		</footer>
    </div>
</body>
</html>
