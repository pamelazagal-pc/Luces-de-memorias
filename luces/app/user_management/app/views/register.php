<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    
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
                    <span class="material-symbols-outlined">person_add</span>
                    <h1 id="header-title">REGISTRO DE USUARIO</h1>
                </div>
                <div class="header-icons">
                    <a href="/proyecto/luces/index.php" class="material-symbols-outlined" title="Menú Principal">home</a>
                    <a href="index.php?action=login" class="material-symbols-outlined" title="Iniciar Sesión">lock_open</a>
                </div>
            </div>
        </header>

        <div id="wrapper">
            <div class="crud-form-container">
                <h2 class="page-title">Crear Nueva Cuenta</h2>
                
                <?php if (isset($_GET['error'])): ?>
                    <p style="color: red; text-align: center; margin-bottom: 15px;">
                        <?php echo htmlspecialchars($_GET['error']); ?>
                    </p>
                <?php endif; ?>

                <form action="index.php?action=register" method="post" class="crud-form">
                    <div class="crud-form-group">
                        <label for="nombre">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" required>
                    </div>
                    <div class="crud-form-group">
                        <label for="apellidos">Apellidos:</label>
                        <input type="text" name="apellidos" id="apellidos" required>
                    </div>
                    <div class="crud-form-group">
                        <label for="fechaNac">Fecha de Nacimiento:</label>
                        <input type="date" name="fechaNac" id="fechaNac"  required min="1910-01-01" max="2005-12-31">
                    </div>
                    <div class="crud-form-group">
                        <label for="email">Email:</label>
                        <input type="email" name="email" id="email" required>
                    </div>
                    <div class="crud-form-group">
                        <label for="password">Contraseña:</label>
                        <input type="password" name="password" id="password" required>
                    </div>
                    
                    <button type="submit" name="enviar" class="crud-submit-button">
                        Registrarse
                    </button>
                    
                    <a href="index.php?action=login" class="crud-back-link">
                        ¿Ya tienes cuenta? Inicia Sesión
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
