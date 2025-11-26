<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    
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
                <h2 class="page-title">Editar Usuario</h2>
                
                <form action="index.php?action=actualizar" method="post" class="crud-form">
                    <input type="hidden" name="idUsuario" value="<?php echo $usuario['idUsuario']; ?>">
                    <div class="crud-form-group">
                        <label for="nombre">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" value="<?php echo $usuario['nombre']; ?>" required>
                    </div>
                    <div class="crud-form-group">
                        <label for="apellidos">Apellidos:</label>
                        <input type="text" name="apellidos" id="apellidos" value="<?php echo $usuario['apellidos']; ?>" required>
                    </div>
                    <div class="crud-form-group">
                        <label for="fechaNac">Fecha de Nacimiento:</label>
                        <input type="date" name="fechaNac" id="fechaNac" value="<?php echo $usuario['fechaNac']; ?>" required>
                    </div>
                    <div class="crud-form-group">
                        <label for="email">Email:</label>
                        <input type="text" name="email" id="email" value="<?php echo $usuario['email']; ?>" required>
                    </div>
                    <div class="crud-form-group">
                        <label for="contraseña">Nueva Contraseña (dejar vacío para no cambiar):</label>
                        <input type="password" name="contraseña" id="contraseña">
                    </div>
                    
                    <button type="submit" name="actualizar" class="crud-submit-button">
                        Actualizar Usuario
                    </button>
                    
                    <a href="index.php?action=consultar" class="crud-back-link">
                        Cancelar y Volver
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
