

const hangmanStages = [
    `
  +---+
  |   |
      |
      |
      |
      |
=========
    `,
    `
  +---+
  |   |
  O   |
      |
      |
      |
=========
    `,
    `
  +---+
  |   |
  O   |
  |   |
      |
      |
=========
    `,
    `
  +---+
  |   |
  O   |
 /|   |
      |
      |
=========
    `,
    `
  +---+
  |   |
  O   |
 /|\\  |
      |
      |
=========
    `,
    `
  +---+
  |   |
  O   |
 /|\\  |
 /    |
      |
=========
    `,
    `
  +---+
  |   |
  O   |
 /|\\  |
 / \\  |
      |
=========
    `
];

let model;
let startTime; // Para registrar el inicio del tiempo
let timerInterval; // Para controlar el intervalo del temporizador
let score = 0; // Puntuación total del juego
let gamesPlayed = 0; // Contador de juegos jugados (palabras)
const MAX_GAMES = 3; // Límite de juegos
const timerDisplay = document.getElementById('timer-display'); // Nuevo elemento para el temporizador
const scoreDisplay = document.getElementById('score-display'); // Nuevo elemento para la puntuación
const wordDisplay = document.getElementById('word-display');
const keyboard = document.getElementById('keyboard');
const message = document.getElementById('message');
const restartButton = document.getElementById('restart-button');
const hangmanDisplay = document.getElementById('hangman-display');
const categoryDisplay = document.getElementById('category');
const difficultyDisplay = document.getElementById('difficulty-display');

const userIdInput = document.getElementById('current-user-id');
const userId = userIdInput ? parseInt(userIdInput.value) : 32;

function updateDisplay() {
    wordDisplay.textContent = model.getPalabraOculta();
    hangmanDisplay.textContent = hangmanStages[model.getIntentosMaximos() - model.getIntentosRestantes()];
    categoryDisplay.textContent = model.getCategoria();
    scoreDisplay.textContent = `Puntuación: ${score}`;
}

function updateDifficultyDisplay(dificultad) {
    let textoDificultad = '';
    switch(dificultad) {
        case 1:
            textoDificultad = 'Fácil (Nivel 1)';
            break;
        case 2:
            textoDificultad = 'Medio (Nivel 2)';
            break;
        case 3:
            textoDificultad = 'Difícil (Nivel 3)';
            break;
        default:
            textoDificultad = 'Desconocida';
    }
    difficultyDisplay.textContent = 'Dificultad: ' + textoDificultad;
}

function createKeyboard() {
    const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZÑ';
    keyboard.innerHTML = '';
    for (const letter of alphabet) {
        const button = document.createElement('button');
        button.textContent = letter;
        button.classList.add('key-button');
        button.addEventListener('click', () => handleGuess(letter, button));
        keyboard.appendChild(button);
    }
}

function handleGuess(letter, button) {
    if (model.getJuegoTerminado() || button.disabled) {
        return;
    }

    const result = model.intentarLetra(letter);
    button.disabled = true;

    if (result.estado === 'acierto') {
        button.style.backgroundColor = '#28a745'; // Verde para acierto
    } else if (result.estado === 'fallo') {
        button.style.backgroundColor = '#dc3545'; // Rojo para fallo
    }

    updateDisplay();
    checkGameStatus();
}

function checkGameStatus() {
    const status = model.verificarEstadoJuego();
    if (status === 'ganado') {
        message.textContent = '¡Felicidades! Has adivinado la palabra.';
        message.style.color = '#28a745';
        endGame('ganado');
    } else if (status === 'perdido') {
        message.textContent = `¡Oh no! La palabra era: ${model.palabraActual}`;
        message.style.color = '#dc3545';
        endGame('perdido');
    } else if (model.getIntentosRestantes() === 0) {
        // Doble chequeo por si acaso, aunque verificarEstadoJuego debería haberlo capturado
        message.textContent = `¡Oh no! La palabra era: ${model.palabraActual}`;
        message.style.color = '#dc3545';
        endGame('perdido');
    }
}

function endGame(status) {
    stopTimer(); // Detener el temporizador al finalizar la palabra
    model.juegoTerminado = true;

    if (status === 'ganado') {
        const finalTimeMs = Date.now() - startTime;
        const points = calculateScore(finalTimeMs);
        score += points;
        message.textContent += ` Puntos obtenidos: ${points}. Puntuación total: ${score}.`;
        updateDisplay(); // Actualizar la puntuación total
    }

    // Deshabilitar todas las teclas
    const buttons = keyboard.querySelectorAll('.key-button');
    buttons.forEach(button => {
        button.disabled = true;
    });
    
    // Mostrar el botón de reiniciar si quedan palabras
    // El contador de juegos se incrementará en resetGame
    if (model.getPalabrasRestantes() > 0) {
        restartButton.textContent = 'Siguiente Palabra';
        restartButton.style.display = 'block';
    } else {
        restartButton.textContent = 'Jugar de Nuevo (Fin de Palabras)';
        restartButton.style.display = 'block';
        // Lógica para guardar la puntuación total del juego
        const finalTimeMs = Date.now() - startTime;
        saveScore(score, model.getDificultad(), finalTimeMs, model.idAhorcadoActual);
    }
}

function resetGame() {
    gamesPlayed++; // Incrementar el contador de juegos al pasar a la siguiente palabra
    
    if (gamesPlayed >= MAX_GAMES) {
        alert("Has completado 3 palabras. Serás redirigido al menú principal.");
        // Redirigir al menú principal (ruta corregida a 5 niveles)
        window.location.href = '../../../../../index.php';
        return;
    }

    if (model.getPalabrasRestantes() > 0) {
        model.seleccionarNuevaPalabra();
        message.textContent = '';
        message.style.color = '#333';
        createKeyboard();
        updateDisplay();
        restartButton.style.display = 'none';
        
        // Reiniciar temporizador
        startTime = Date.now();
        startTimer();
    } else {
        // Si no quedan palabras, redirigir a la selección de dificultad o recargar
        window.location.href = './ahorcadoController.php';
    }
}

async function initGame() {
    model = new AhorcadoModel(DIFICULTAD);
    const loaded = await model.cargarPalabras();
    
    updateDifficultyDisplay(DIFICULTAD); // Mostrar la dificultad al inicio
    
    if (loaded) {
        createKeyboard();
        updateDisplay();
        
        // Iniciar temporizador para la primera palabra
        startTime = Date.now();
        startTimer();
    } else {
        message.textContent = 'Error al iniciar el juego. No se pudieron cargar las palabras.';
        message.style.color = '#dc3545';
    }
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

// Función para calcular la puntuación basada en el tiempo
function calculateScore(timeInMilliseconds) {
    const timeInSeconds = timeInMilliseconds / 1000;
    const fourMinutes = 240; // 4:00 min
    const sixMinutes = 360; // 6:00 min
    const sevenMinutes = 420; // 7:00 min

    if (timeInSeconds <= fourMinutes) {
        return 100;
    } else if (timeInSeconds <= sixMinutes) {
        return 50;
    } else if (timeInSeconds >= sevenMinutes) {
        return 25;
    } else {
        // Rango entre 6:00 y 7:00 minutos, lo asignaremos a 50 puntos para ser más generoso.
        return 50;
    }
}

restartButton.addEventListener('click', resetGame);

// Función para guardar la puntuación
async function saveScore(score, dificultad, tiempoFinal, idahorcado) {
    const data = {
        userId: userId,
        score: score,
        dificultad: dificultad,
        tiempoFinal: tiempoFinal / 1000, // Convertir a segundos
        idahorcado: idahorcado
    };

    try {
        const response = await fetch('api.php?action=save_score', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (result.success) {
            console.log('Puntuación guardada con éxito:', result.message);
        } else {
            console.error('Error al guardar la puntuación:', result.message);
            alert('Error al guardar la puntuación: ' + result.message);
        }
    } catch (error) {
        console.error('Error de red al intentar guardar la puntuación:', error);
        alert('Error de red al intentar guardar la puntuación.');
    }
}

// Inicializar el juego al cargar la página
window.onload = initGame;
