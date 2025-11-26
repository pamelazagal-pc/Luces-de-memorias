<?php 
    // Si existe un mensaje de error, se usa, si no, se inicializa a null
    $error_message = isset($error_message) ? $error_message : null;
?>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Cuidador</title>
    
    <!-- Importación de Iconos de Google (Necesario para los iconos) -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    
    <!-- CSS Estructural del Módulo -->
    <link rel="stylesheet" href="/proyecto/luces/app/user_management/public/css/styles.css">
</head>
<body>
    <div class="min-h-screen flex-col">
        <!-- Barra de Navegación Superior (Consistente) -->
        <header class="main-header">
            <div class="header-content">
                <div class="header-logo">
                    <span class="material-symbols-outlined">supervisor_account</span>
                    <h1 id="header-title">INICIO DE SESIÓN - CUIDADOR</h1>
                </div>
                <div class="header-icons">
                    <a href="/proyecto/luces/index.php" class="material-symbols-outlined" title="Menú Principal">home</a>
                    <span class="material-symbols-outlined">settings</span>
                </div>
            </div>
        </header>

        <div id="wrapper">
            <div class="crud-form-container">
                <h2 class="page-title">Bienvenido de Vuelta</h2>
                
                <?php if ($error_message): ?>
                    <p style="color: red; text-align: center; margin-bottom: 15px;">
                        <?php echo htmlspecialchars($error_message); ?>
                    </p>
                <?php endif; ?>

                <form action="index.php?action=login_cuidador" method="post" class="crud-form">
                    <div class="crud-form-group">
                        <label for="email">Email:</label>
                        <input type="email" name="email" id="email" required>
                    </div>
                    <div class="crud-form-group">
                        <label for="contraseña">Contraseña:</label>
                        <input type="password" name="contraseña" id="contraseña" required>
                    </div>
                    
                    <button type="submit" name="enviar" class="crud-submit-button">
                        Iniciar Sesión
                    </button>
                    
                    <a href="index.php?action=login" class="crud-back-link">
                        Iniciar Sesión como Usuario
                    </a>
                </form>
            </div>
        </div>
        
        <!-- Footer (Consistente) -->
        <footer class="main-footer">
            <div class="footer-content">
                Derechos Reservados © 2024 LUCES DE MEMORIA
            </div>
        </footer>
    </div>
</body>
</html>
