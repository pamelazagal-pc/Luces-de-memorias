document.addEventListener('DOMContentLoaded', () => {
    const configArea = document.getElementById('config-area');
    const gameArea = document.getElementById('game-area');
    const timeDisplay = document.getElementById('time-display');
    let startTime; // Para registrar el inicio del tiempo
    let timerInterval; // Para controlar el intervalo del temporizador
    const imageLeft = document.getElementById('image-left');
    const imageRight = document.getElementById('image-right');
    const submitCountButton = document.getElementById('submit-count-button');
    const userCountInput = document.getElementById('user-count');
    const difficultyButtons = document.querySelectorAll('.difficulty-button');
    const restartGameButton = document.getElementById('restart-game-button');
    let currentDifficulty = 'easy'; // Guardar la dificultad actual

     let elapsedTime = 0; // Tiempo transcurrido en segundos

    function formatTime(seconds) {
        const minutes = Math.floor(seconds / 60);
        const secs = seconds % 60;
        return `${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
    }

    function startTimer() {
        gameModel.clearTimerInterval();
        startTime = Date.now();
        
        const interval = setInterval(() => {
            elapsedTime = Math.floor((Date.now() - startTime) / 1000);
            timeDisplay.textContent = formatTime(elapsedTime);
        }, 1000);

        gameModel.setTimerInterval(interval);
    }

    function stopTimer() {
        gameModel.clearTimerInterval();
    }

    function calculateTimeScore(timeInSeconds) {
        const fourMinutes = 240; // 4:00 min
        const fiveMinutes = 300; // 5:00 min
        const sixMinutes = 360; // 6:00 min

        if (timeInSeconds <= fourMinutes) {
            return 100;
        } else if (timeInSeconds <= fiveMinutes) {
            return 50;
        } else if (timeInSeconds >= sixMinutes) {
            return 25;
        } else {
            // Rango entre 5:00 y 6:00 minutos, lo asignaremos a 50 puntos para ser más generoso.
            return 50;
        }
    }

    function loadGameImages(difficulty) {
        const paths = gameModel.getImagePaths(difficulty);
        // Agregar un parámetro de caché para forzar la recarga
        const cacheBuster = '?' + new Date().getTime();
        imageLeft.src = paths.base + cacheBuster;
        imageRight.src = paths.diff + cacheBuster;
    }

        function saveGameScore(score, timeInSeconds, iddiferencia) {
        // Obtener el ID del usuario inyectado en el HTML
        const userIdInput = document.getElementById('current-user-id');
        const userId = userIdInput ? parseInt(userIdInput.value) : 32;
        
        // El ID de la diferencia se obtiene del parámetro, que se mapea a la dificultad.
        // const iddiferencia = 1;

        fetch('../controllers/api.php?action=save_score', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                userId: userId,
                score: score,
                dificultad: currentDifficulty,
                tiempoFinal: timeInSeconds, // Pasar el tiempo en segundos
                iddiferencia: iddiferencia, // Enviar el ID de la diferencia
            }),
        })
        .then(response => response.json())
        .then(data => {
            console.log('Puntuación guardada:', data);
            if (data.success) {
                alert("Datos guardados correctamente. Serás redirigido al menú principal.");
                window.location.href = '../../index.php';
            } else {
                alert("Error al guardar los datos: " + data.message);
            }
        })
        .catch((error) => {
            console.error('Error al guardar la puntuación:', error);
            alert("Error al guardar la puntuación. Serás redirigido al menú principal.");
            window.location.href = '../../index.php';
        });
    }

    function endGame(success) {
        stopTimer(); // Detener el temporizador
        gameModel.setGameActive(false);

        const totalDiffs = gameModel.getTotalDifferences();
        const userCount = parseInt(userCountInput.value, 10);
        
        let message = '';
        let finalScore = 0;

        if (success && userCount === totalDiffs) {
            // El juego termina por éxito 
            finalScore = calculateTimeScore(elapsedTime);
            const timeInMinutes = elapsedTime / 60;
            
            message = `¡Felicidades! Encontraste las ${totalDiffs} diferencias en ${formatTime(elapsedTime)}.
            
            ¡Has obtenido ${finalScore} puntos!`;
            
            alert(message);
            
            // Guardar la puntuación
            // Mapear la dificultad a iddiferencia (1=fácil, 2=medio, 3=difícil)
            let iddiferencia;
            switch(currentDifficulty) {
                case 'easy':
                    iddiferencia = 1;
                    break;
                case 'medium':
                    iddiferencia = 2;
                    break;
                case 'hard':
                    iddiferencia = 3;
                    break;
                default:
                    iddiferencia = 1;
            }
            saveGameScore(finalScore, elapsedTime, iddiferencia); // Pasar elapsedTime en segundos y el iddiferencia
            
        } else if (success && userCount !== totalDiffs) {
            // El juego termina por el botón, pero el conteo es incorrecto
            const difficulty = gameModel.getState().difficulty;
            const details = gameModel.getDifferenceDetails(difficulty);
            const detailsString = details.join(", ");
            
            message = `Resultado Incorrecto. Encontraste ${userCount} diferencias. El número correcto era ${totalDiffs}.
            
            Las diferencias son: ${detailsString}.`;
            
            alert(message);
            // No guardar puntuación si es incorrecto
            window.location.href = '../../index.php';
            
        } else if (!success) {
            // El juego termina por tiempo agotado
            message = `¡Tiempo agotado! Encontraste ${userCount} diferencias.`;
            alert(message);
            window.location.href = '../../index.php';
        }
    }

    function handleSubmitCount() {
        if (!gameModel.isGameActive()) return;

        endGame(true);
    }

    function startGame() {
        gameModel.setGameActive(true);
        loadGameImages(gameModel.getState().difficulty);
        elapsedTime = 0; // Reiniciar el tiempo transcurrido
        startTimer();

        configArea.classList.add('hidden');
        gameArea.classList.remove('hidden');
    }

    function resetGame() {
        gameModel.reset();
        
        configArea.classList.remove('hidden');
        gameArea.classList.add('hidden');
        
        difficultyButtons.forEach(button => button.classList.remove('selected'));
        timeDisplay.textContent = formatTime(0); 
        userCountInput.value = 0;
        
        // Limpiar imágenes
        imageLeft.src = '';
        imageRight.src = '';
    }

    function handleDifficultySelect(event) {
        const selectedDifficulty = event.currentTarget.dataset.difficulty;
        
        currentDifficulty = selectedDifficulty; // Guardar la dificultad seleccionada
        gameModel.setDifficulty(selectedDifficulty);
        
        difficultyButtons.forEach(button => {
            button.classList.remove('selected');
        });
        event.currentTarget.classList.add('selected');
        
        startGame();
    }

    // Event Listeners
    difficultyButtons.forEach(button => {
        button.addEventListener('click', handleDifficultySelect);
    });

    submitCountButton.addEventListener('click', handleSubmitCount);
    restartGameButton.addEventListener('click', resetGame);

    // Inicialización
    resetGame();
});
