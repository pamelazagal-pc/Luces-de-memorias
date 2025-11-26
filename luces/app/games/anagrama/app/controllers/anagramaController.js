
document.addEventListener('DOMContentLoaded', () => {
    const model = new AnagramaModel();
    let score = 0; // Inicializar la puntuación
    let gamesPlayed = 0; // Contador de juegos jugados (palabras acertadas)
    const MAX_GAMES = 3; // Límite de juegos
    let startTime; // Para registrar el inicio del tiempo
    let timerInterval; // Para controlar el intervalo del temporizador
    let totalTimeInSeconds = 0; // Tiempo total acumulado de las 3 palabras
    let currentWordIds = []; // Array para almacenar los IDs de las palabras jugadas
    const timerDisplay = document.getElementById('timer-display'); // Nuevo elemento para el temporizador
    const gameContainer = document.getElementById('game-container');
    const scrambledWordDisplay = document.getElementById('scrambled-word');
    const hintDisplay = document.getElementById('hint');
    const answerInput = document.getElementById('answer-input');
    const checkButton = document.getElementById('check-button');
    const messageDisplay = document.getElementById('message');
    const nextButton = document.getElementById('next-button');
    
    
    // Obtenemos la dificultad inyectada por PHP
    const difficultyInput = document.getElementById('current-difficulty');
    const initialDifficulty = difficultyInput ? parseInt(difficultyInput.value) : 1;

    let currentDifficulty = initialDifficulty;

    // Función para iniciar o reiniciar el juego
    async function startGame(difficulty) {
        stopTimer(); // Detener cualquier temporizador anterior
        startTime = Date.now(); // Registrar el tiempo de inicio
        startTimer(); // Iniciar el nuevo temporizador
        currentDifficulty = difficulty;
        scrambledWordDisplay.textContent = "CARGANDO...";
        hintDisplay.textContent = "Pista: ...";
        
        const wordData = await model.getWordByDifficulty(currentDifficulty);

        if (!wordData) {
            scrambledWordDisplay.textContent = "No hay palabras para esta dificultad.";
            hintDisplay.textContent = "";
            checkButton.disabled = true;
            nextButton.style.display = 'none';
            return;
        }

        scrambledWordDisplay.textContent = wordData.scrambled;
        hintDisplay.textContent = `Pista: ${wordData.group}`;
        answerInput.value = '';
        messageDisplay.textContent = '';
        checkButton.disabled = false;
        nextButton.style.display = 'none';
    }

    // Función para iniciar el temporizador
    function startTimer() {
        if (timerDisplay) {
            timerInterval = setInterval(() => {
                const elapsedTime = Date.now() - startTime;
                const minutes = Math.floor(elapsedTime / 60000);
                const seconds = Math.floor((elapsedTime % 60000) / 1000);
                timerDisplay.textContent = `Tiempo: ${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            }, 1000);
        }
    }

    // Función para detener el temporizador
    function stopTimer() {
        clearInterval(timerInterval);
    }

    // Manejador del botón de verificación
    checkButton.addEventListener('click', () => {
        const userAnswer = answerInput.value.trim();
        if (model.checkAnswer(userAnswer)) {
            stopTimer(); // Detener el temporizador al acertar
            const finalTimeMs = Date.now() - startTime;
            const finalTimeSeconds = finalTimeMs / 1000;
            totalTimeInSeconds += finalTimeSeconds; // Acumular tiempo
            
            const points = calculateScore(finalTimeMs);
            score += points; // Sumar la puntuación basada en el tiempo
            
            // Guardar el ID de la palabra jugada
            currentWordIds.push(model.currentWordId);

            messageDisplay.textContent = `¡Correcto! La palabra era ${model.currentWord}. Puntos obtenidos: ${points}. Puntuación total: ${score}.`;
            messageDisplay.style.color = 'green';
            checkButton.disabled = true;
            nextButton.style.display = 'block';
        } else {
            messageDisplay.textContent = "Incorrecto. Inténtalo de nuevo.";
            messageDisplay.style.color = 'red';
        }
    });

    // Manejador del botón Siguiente
    nextButton.addEventListener('click', () => {
        gamesPlayed++;
        if (gamesPlayed >= MAX_GAMES) {
            endGame(); // Lógica para guardar la puntuación final
        } else {
            startGame(currentDifficulty);
        }
    });

    // Función para calcular la puntuación basada en el tiempo
    function calculateScore(timeInMilliseconds) {
        const timeInSeconds = timeInMilliseconds / 1000;
        const oneMinuteThirtySeconds = 90; // 1:30 min
        const twoMinutesThirtySeconds = 150; // 2:30 min
        const threeMinutes = 180; // 3:00 min

        if (timeInSeconds <= oneMinuteThirtySeconds) {
            return 100;
        } else if (timeInSeconds <= twoMinutesThirtySeconds) {
            return 50;
        } else if (timeInSeconds >= threeMinutes) {
            return 25;
        } else {
            return 50;
        }
    }

    // Lógica para finalizar el juego
    function endGame() {
        // Calcular el tiempo promedio de las 3 palabras en minutos
        const averageTimeInMinutes = (totalTimeInSeconds / MAX_GAMES) / 60;
        
        alert("Juego Terminado. Puntuación: " + score);

        // Lógica para guardar la puntuación
        // Obtener el ID del usuario inyectado en el HTML
        const userIdInput = document.getElementById('current-user-id');
        const userId = userIdInput ? parseInt(userIdInput.value) : 1; 
        const dificultad = initialDifficulty;
        
        // Usar el ID de la primera palabra jugada (o podrías usar otro criterio)
        const idanagrama = currentWordIds[0] || 1;

        fetch('../controllers/api.php?action=save_score', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                userId: userId,
                score: score,
                dificultad: dificultad,
                tiempoFinal: averageTimeInMinutes.toFixed(3), // Tiempo promedio en minutos con 3 decimales
                idanagrama: idanagrama
            }),
        })
        .then(response => response.json())
        .then(data => {
            console.log('Puntuación guardada:', data);
            if (data.success) {
                // Redirigir al menú principal después de guardar
                alert("Datos guardados correctamente. Serás redirigido al menú principal.");
                window.location.href = '../../../../../index.php';
            } else {
                alert("Error al guardar los datos: " + data.message);
                window.location.href = '../../../../../index.php';
            }
        })
        .catch((error) => {
            console.error('Error al guardar la puntuación:', error);
            alert("Error al guardar la puntuación. Serás redirigido al menú principal.");
            window.location.href = '../../../../../index.php';
        });
    }

    startGame(initialDifficulty);
});
