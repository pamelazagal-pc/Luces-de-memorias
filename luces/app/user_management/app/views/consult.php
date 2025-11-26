
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
    
    <!-- Importación de Iconos de Google (Necesario para los iconos) -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    
    <!-- CSS Estructural del Módulo -->
    <link rel="stylesheet" href="/proyecto/luces/app/user_management/public/css/styles.css">

    <style>
        /* Estilos adicionales para la tabla */
        .crud-table th, .crud-table td {
            white-space: nowrap;
        }
    </style>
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
                </div>
            </div>
        </header>

        <div id="wrapper">
            <h2 class="page-title">Lista de Usuarios</h2>
            
            <div class="crud-insert-button-container">
                <?php if (isset($_GET['message'])): ?>
                    <div style="padding: 10px; margin-bottom: 15px; border: 1px solid #4CAF50; background-color: #e8f5e9; color: #388e3c; border-radius: 4px;">
                        <?php echo htmlspecialchars($_GET['message']); ?>
                    </div>
                <?php endif; ?>
                <a href="index.php?action=insertar" class="main-action-button">
                    <span class="material-symbols-outlined">person_add</span>
                    Insertar Nuevo Usuario
                </a>
                
                <!-- Botón para Respaldo de Base de Datos -->
                <a href="index.php?controller=Backup&action=create" class="main-action-button" style="background-color: #4CAF50;">
                    <span class="material-symbols-outlined">cloud_download</span>
                    Hacer Respaldo DB
                </a>
                
                <!-- Botón para Restaurar Base de Datos -->
                <a href="index.php?controller=Backup&action=restore" class="main-action-button" style="background-color: #FF9800;">
                    <span class="material-symbols-outlined">cloud_upload</span>
                    Restaurar DB
                </a>
            </div>

            <div class="crud-table-container">
                <table class="crud-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellidos</th>
                            <th>Fecha Nac.</th>
                            <th>Email</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($usuarios->num_rows > 0) {
                            while($row = $usuarios->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row["idUsuario"] . "</td>";
                                echo "<td>" . $row["nombre"] . "</td>";
                                echo "<td>" . $row["apellidos"] . "</td>";
                                echo "<td>" . $row["fechaNac"] . "</td>";
                                echo "<td>" . $row["email"] . "</td>";
                                echo "<td>";
                                
                                // Botón de Asignar Superusuario (Nuevo)
                                echo "<a href='index.php?action=asignar_superusuario&id=" . $row["idUsuario"] . "' class='action-link' title='Asignar Superusuario'>";
                                echo "<span class='material-symbols-outlined'>person_add</span>";
                                echo "</a>";
                                
                                // Botón de Editar
                                echo "<a href='index.php?action=editar&id=" . $row["idUsuario"] . "' class='action-link' title='Editar'>";
                                echo "<span class='material-symbols-outlined'>edit</span>";
                                echo "</a>";
                                
                                // Botón de Eliminar
                                echo "<a href='index.php?action=eliminar&id=" . $row["idUsuario"] . "' onclick='return confirm(\"¿Estás seguro de que quieres eliminar a " . $row["nombre"] . "?\")' class='action-link delete-link' title='Eliminar'>";
                                echo "<span class='material-symbols-outlined'>delete</span>";
                                echo "</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='crud-table-empty'>No hay usuarios registrados.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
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
