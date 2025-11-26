<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignar Superusuario</title>
    
    <!-- Importación de Iconos de Google (Necesario para los iconos) -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    
    <!-- CSS Estructural del Módulo (Ruta Absoluta) -->
    <link rel="stylesheet" href="/proyecto/luces/app/user_management/public/css/styles.css">
</head>
<body>
    <div class="min-h-screen flex-col">
        <!-- Barra de Navegación Superior (Consistente) -->
        <header class="main-header">
            <div class="header-content">
                <div class="header-logo">
                    <span class="material-symbols-outlined">group</span>
                    <h1 id="header-title">ASIGNAR SUPERUSUARIO</h1>
                </div>
                <div class="header-icons">
                    <a href="/proyecto/luces/index.php" class="material-symbols-outlined" title="Menú Principal">home</a>
                    <a href="index.php?action=consultar" class="material-symbols-outlined" title="Consultar Usuarios">group</a>
                </div>
            </div>
        </header>

        <div id="wrapper">
            <div class="crud-form-container">
                <h2 class="page-title">Datos del Superusuario para: <?php echo htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellidos']); ?></h2>
                
                <form action="index.php?action=insertar_superusuario" method="POST" class="crud-form">
                    <input type="hidden" name="idUsuario" value="<?php echo htmlspecialchars($usuario['idUsuario']); ?>">
                    
                    <div class="crud-form-group">
                        <label for="nom">Nombre:</label>
                        <input type="text" id="nom" name="nom" required>
                    </div>

                    <div class="crud-form-group">
                        <label for="ape">Apellidos:</label>
                        <input type="text" id="ape" name="ape" required>
                    </div>

                    <div class="crud-form-group">
                        <label for="fenaci">Fecha de Nacimiento:</label>
                        <input type="date" id="fenaci" name="fenaci" required min="1910-01-01" max="2005-12-31">
                    </div>

                    <div class="crud-form-group">
                        <label for="telefono">Teléfono:</label>
                        <input type="text" id="telefono" name="telefono" required>
                    </div>

                    <div class="crud-form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="crud-form-group">
                        <label for="relacion">Relación con el Usuario:</label>
                        <input type="text" id="relacion" name="relacion" required>
                    </div>

                    <div class="crud-form-group">
                        <label for="contraseña">Contraseña:</label>
                        <input type="password" id="contraseña" name="contraseña" required>
                    </div>

                    <button type="submit" name="enviar" class="crud-submit-button">
                        Asignar Superusuario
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
