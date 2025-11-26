<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertar Usuario</title>
    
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
                    <span class="material-symbols-outlined">group</span>
                    <h1 id="header-title">GESTIÓN DE USUARIOS</h1>
                </div>
                <div class="header-icons">
                    <a href="/proyecto/luces/index.php" class="material-symbols-outlined" title="Menú Principal">home</a>
                    <a href="index.php?action=insertar" class="material-symbols-outlined" title="Registrar Usuario">person</a>
                    <span class="material-symbols-outlined">settings</span>
                </div>
            </div>
        </header>

        <div id="wrapper">
            <div class="crud-form-container">
                <h2 class="page-title">Insertar Nuevo Usuario</h2>
                
                <form action="index.php?action=insertar" method="post" class="crud-form">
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
                        <input type="date" name="fechaNac" id="fechaNac" required>
                    </div>
                    <div class="crud-form-group">
                        <label for="email">Email:</label>
                        <input type="text" name="email" id="email" required>
                    </div>
                    <div class="crud-form-group">
                        <label for="contraseña">Contraseña:</label>
                        <input type="password" name="contraseña" id="contraseña" required>
                    </div>
                    
                    <button type="submit" name="enviar" class="crud-submit-button">
                        Registrar Usuario
                    </button>
                    
                    <a href="index.php?action=consultar" class="crud-back-link">
                        Volver a la Lista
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
