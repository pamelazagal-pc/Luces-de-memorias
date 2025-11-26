<?php
$userName = isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Usuario';

$music_options = [
    [
        'title' => 'Música Relajante',
        'description' => 'Música suave para la calma y la concentración.',
        'video_id' => '0UN_HbOTTcI',
        'icon' => 'spa'
    ],
    [
        'title' => 'Música Clásica ',
        'description' => 'Grandes composiciones para estimular la mente.',
        'video_id' => 'TmpdoZNqQuU',
        'icon' => 'piano'
    ],
    [
        'title' => 'Sonidos de la Naturaleza',
        'description' => 'Ambientes naturales para un descanso profundo.',
        'video_id' => 'q76bMs-NwRk',
        'icon' => 'forest'
    ],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selección de Música</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <link rel="stylesheet" href="../../../public/css/main.css">
    <style>
        .music-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            text-decoration: none;
            color: #333;
            background-color: #f0f9ff;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .music-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        .music-card .material-symbols-outlined {
            font-size: 48px;
            color: #007bff;
            margin-bottom: 10px;
        }
        .music-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="min-h-screen flex flex-col">
        <header class="main-header">
            <div class="header-content">
                <div class="header-logo">
                    <span class="material-symbols-outlined">music_note</span>
                    <h1 id="header-title">SELECCIÓN DE MÚSICA</h1>
                </div>
                <div class="header-icons">
                    <a href="../../../index.php" class="material-symbols-outlined" title="Menú Principal">home</a>
                </div>
            </div>
        </header>

        <main class="main-content">
            <div class="welcome-card">
                <h2>Hola, <?php echo $userName; ?></h2>
                <p>Elige una opción para escuchar música relajante.</p>
            </div>

            <p class="selection-title">Opciones de Audio</p>

            <div class="music-grid">
                <?php foreach ($music_options as $option): ?>
                    <a href="index.php?action=play&v=<?php echo htmlspecialchars($option['video_id']); ?>" class="music-card">
                        <span class="material-symbols-outlined"><?php echo htmlspecialchars($option['icon']); ?></span>
                        <h3><?php echo htmlspecialchars($option['title']); ?></h3>
                        <p><?php echo htmlspecialchars($option['description']); ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </main>

        <footer class="main-footer">
            <div class="footer-content">
                Derechos Reservados © 2024 LUCES DE MEMORIA
            </div>
        </footer>
    </div>
</body>
</html>
