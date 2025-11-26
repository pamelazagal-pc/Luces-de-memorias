<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Palabras</title>
    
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
            <div class="crud-container" style="width: 100%;">
                <?php if (isset($_GET['message'])): ?>
                    <div class="success-message"><?php echo htmlspecialchars($_GET['message']); ?></div>
                <?php endif; ?>

                <h2 class="page-title">Lista de Palabras para Ahorcado</h2>
                
                <div class="crud-insert-button-container">
                    <a href="index.php?action=insertar" class="main-action-button">
                        <span class="material-symbols-outlined">add</span>
                        Insertar Nueva Palabra
                    </a>
                </div>

                <?php if ($num > 0): ?>
                    <div class="crud-table-container">
                        <table class="crud-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Respuesta</th>
                                <th>Clasificación (Pista)</th>
                                <th>Dificultad</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($palabras as $palabra): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($palabra['idahorcado']); ?></td>
                                    <td><?php echo htmlspecialchars($palabra['respuesta']); ?></td>
                                    <td><?php echo htmlspecialchars($palabra['clasificacion']); ?></td>
                                    <td><?php echo htmlspecialchars($palabra['dificultad']); ?></td>
                                    <td class="actions-cell">
                                        <a href="index.php?action=editar&id=<?php echo $palabra['idahorcado']; ?>" class="action-link edit-link" title="Editar">
                                            <span class="material-symbols-outlined">edit</span>
                                        </a>
                                        <a href="index.php?action=eliminar&id=<?php echo $palabra['idahorcado']; ?>" class="action-link delete-link" title="Eliminar" onclick="return confirm('¿Estás seguro de que deseas eliminar esta palabra?');">
                                            <span class="material-symbols-outlined">delete</span>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                <?php else: ?>
                    <p class="no-records">No hay palabras registradas.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Footer -->
        <footer class="main-footer">
            <div class="footer-content">
                Derechos Reservados © 2024 LUCES DE MEMORIA
            </div>
        </footer>
    </div>
</body>
</html>
