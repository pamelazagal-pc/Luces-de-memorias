<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Palabra</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <link rel="stylesheet" href="/proyecto/luces/app/user_management/public/css/styles.css">
</head>
<body>
    <div class="min-h-screen flex-col">
        <header class="main-header">
            <div class="header-content">
                <div class="header-logo">
                    <span class="material-symbols-outlined">sort_by_alpha</span>
                    <h1 id="header-title">GESTOR DE PALABRAS</h1>
                </div>
                <div class="header-icons">
                    <a href="/proyecto/luces/index.php" class="material-symbols-outlined" title="Menú Principal">home</a>
                    <a href="../../../../user_management/index.php?action=consultar" class="material-symbols-outlined" title="Gestionar Usuarios">group</a>
                    <a href="../../ahorcadoController.php" class="material-symbols-outlined" title="Regresar al Juego">settings</a>
                </div>
            </div>
        </header>

	        <div id="wrapper">
	            <h2 class="page-title">Editar Palabra</h2>
	            <div class="crud-form-container">
	                <form action="index.php?action=actualizar" method="post">
	                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($palabra['idahorcado']); ?>">
	                    
	                    <div class="crud-form-group">
	                        <label for="respuesta">Palabra (Respuesta):</label>
	                        <input type="text" name="respuesta" id="respuesta" class="crud-form-group input" value="<?php echo htmlspecialchars($palabra['respuesta']); ?>" required>
	                    </div>
	                    <div class="crud-form-group">
	                        <label for="grupo">Clasificación (Pista):</label>
	                        <input type="text" name="clasificacion" id="grupo" class="crud-form-group input" value="<?php echo htmlspecialchars($palabra['clasificacion']); ?>" required>
	                    </div>
	                    <div class="crud-form-group">
	                        <label for="dificultad">Dificultad (1, 2 o 3):</label>
	                        <input type="number" name="dificultad" id="dificultad" class="crud-form-group input" min="1" max="3" value="<?php echo htmlspecialchars($palabra['dificultad']); ?>" required>
	                    </div>
	                    
	                    <button type="submit" class="crud-submit-button">Actualizar Palabra</button>
	                    <a href="index.php?action=consultar" class="crud-back-link">Cancelar y Volver</a>
	                </form>
	            </div>
	        </div>

        <footer class="main-footer">
            <div class="footer-content">
                Derechos Reservados © 2024 LUCES DE MEMORIA
            </div>
        </footer>
    </div>
</body>
</html>
