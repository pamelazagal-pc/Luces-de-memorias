document.addEventListener('DOMContentLoaded', () => {
    const configArea = document.getElementById('config-area');
    const gameArea = document.getElementById('game-area');
    const gameBoard = document.getElementById('game');
    const matchedPairsDisplay = document.getElementById('matched-pairs');
    const totalPairsDisplay = document.getElementById('total-pairs');
    const movesDisplay = document.getElementById('moves');
    const restartButton = document.getElementById('restart-button');
    const timerDisplay = document.getElementById('timer-display'); // Nuevo elemento para el temporizador
    let startTime; // Para registrar el inicio del tiempo
    let timerInterval; // Para controlar el intervalo del temporizador
    const difficultyButtons = document.querySelectorAll('.difficulty-button');

    const CARD_TEMPLATE = (value) => `
        <div class="card">
            <div class="back border-2 border-primary bg-gray-200 dark:bg-gray-700"></div>
            <div class="face bg-primary text-white">${value}</div>
        </div>
    `;

    function renderBoard() {
        gameBoard.innerHTML = '';
        
        const cards = memoryModel.getCards();
        
        // Ajustar el ancho del tablero según la dificultad
        let columns = 4;
        if (memoryModel.getTotalPairs() === 12) { // 24 cartas
            columns = 6;
        } else if (memoryModel.getTotalPairs() === 16) { // 32 cartas
            columns = 8;
        }
        gameBoard.style.gridTemplateColumns = `repeat(${columns}, 1fr)`;
        gameBoard.style.display = 'grid'; // Asegurar que sea grid para el layout

        cards.forEach(card => {
            const cardElement = document.createElement('div');
            cardElement.innerHTML = CARD_TEMPLATE(card.value);
            
            const cardContainer = cardElement.firstElementChild; 
            cardContainer.dataset.cardId = card.id;
            cardContainer.addEventListener('click', handleCardClick);
            
            if (card.isFlipped) {
                cardContainer.classList.add('active');
            }
            if (card.isMatched) {
                cardContainer.classList.add('matched');
            }

            gameBoard.appendChild(cardElement);
        });
        
        updateStatusDisplay();
    }
    
    function updateStatusDisplay() {
        matchedPairsDisplay.textContent = memoryModel.getMatchedPairs();
        totalPairsDisplay.textContent = memoryModel.getTotalPairs();
        movesDisplay.textContent = memoryModel.getMoves();
    }
    
    function updateCardClass(cardId, className, add) {
        const cardElement = gameBoard.querySelector(`[data-card-id="${cardId}"]`);
        if (cardElement) {
            if (add) {
                cardElement.classList.add(className);
            } else {
                cardElement.classList.remove(className);
            }
        }
    }

    function handleCardClick(event) {
        if (memoryModel.isProcessing()) return;

        const cardElement = event.currentTarget;
        const cardId = parseInt(cardElement.dataset.cardId, 10);

        const wasFlipped = memoryModel.flipCard(cardId);

        if (wasFlipped) {
            updateCardClass(cardId, 'active', true);
            updateStatusDisplay();

            if (memoryModel.getSelectedCardsIds().length === 2) {
                memoryModel.setProcessing(true);

                if (memoryModel.checkForMatch()) {
                    const selectedIds = memoryModel.getSelectedCardsIds();
                    
                    setTimeout(() => {
                        updateCardClass(selectedIds[0], 'matched', true);
                        updateCardClass(selectedIds[1], 'matched', true);
                        memoryModel.setProcessing(false);
                        
                        if (memoryModel.isGameOver()) {
                            setTimeout(endGame, 500);
                        }
                    }, 500);
                    
                } else {
                    setTimeout(() => {
                        const selectedIds = memoryModel.getSelectedCardsIds();
                        updateCardClass(selectedIds[0], 'active', false);
                        updateCardClass(selectedIds[1], 'active', false);
                        memoryModel.unflipCards();
                        memoryModel.setProcessing(false);
                    }, 1000);
                }
            }
        }
    }

    function endGame() {
        stopTimer(); // Detener el temporizador al finalizar el juego
        const moves = memoryModel.getMoves();
        const finalTimeMs = Date.now() - startTime;
        const timeScore = calculateTimeScore(finalTimeMs);
        
        // La puntuación final es la del tiempo, como se solicitó
        const finalScore = timeScore; 
        
        let message = `¡Felicidades! Has completado el juego en ${moves} movimientos.`;
        message += `\n\n¡Has obtenido ${finalScore} puntos!`;
        
        // Opcional: Si se quiere mostrar la puntuación por movimientos (aunque no se use para el score final)
        // const moveScore = memoryModel.calculateScore();
        // message += `\n(Puntuación por movimientos: ${moveScore})`;

	        // Guardar la puntuación
	        const userIdInput = document.getElementById('current-user-id');
	        const userId = userIdInput ? parseInt(userIdInput.value) : 32;
	        const dificultad = memoryModel.getDifficultyValue();
	        const idmemorama = 1; // ID de memorama fijo
	        
	        saveScore(userId, finalScore, dificultad, finalTimeMs / 1000, idmemorama)
	            .then(() => {
	                alert(message);
	                // Redirigir al menú de selección de juegos
	                window.location.href = '../../../../controllers/gameController.php';
	            })
	            .catch((error) => {
	                alert(message + "\n\n(Error al guardar la puntuación: " + error + ")");
	                // Redirigir al menú de selección de juegos incluso si falla el guardado
	                window.location.href = '../../../../controllers/gameController.php';
	            });
    }

    function startGame() {
        memoryModel.startGame();

        configArea.classList.add('hidden');
        gameArea.classList.remove('hidden');
        renderBoard();
        
        // Iniciar temporizador
        startTime = Date.now();
        startTimer();
    }

    function resetGame() {
        stopTimer(); // Asegurar que el temporizador se detenga al resetear
        memoryModel.resetGame();

        configArea.classList.remove('hidden');
        gameArea.classList.add('hidden');
        gameBoard.innerHTML = '';
        
        difficultyButtons.forEach(button => button.classList.remove('selected'));
        updateStatusDisplay();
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
    function calculateTimeScore(timeInMilliseconds) {
        const timeInSeconds = timeInMilliseconds / 1000;
        const threeMinutes = 180; // 3:00 min
        const fourMinutes = 240; // 4:00 min
        const fiveMinutes = 300; // 5:00 min

        if (timeInSeconds <= threeMinutes) {
            return 100;
        } else if (timeInSeconds <= fourMinutes) {
            return 50;
        } else if (timeInSeconds >= fiveMinutes) {
            return 25;
        } else {
            // Rango entre 4:00 y 5:00 minutos, lo asignaremos a 50 puntos para ser más generoso.
            return 50;
        }
    }
    
    function handleDifficultySelect(event) {
        const selectedDifficulty = event.currentTarget.dataset.difficulty;
        
        memoryModel.setDifficulty(selectedDifficulty);
        
        difficultyButtons.forEach(button => {
            button.classList.remove('selected');
        });
        event.currentTarget.classList.add('selected');
        
        startGame();
    }


    difficultyButtons.forEach(button => {
        button.addEventListener('click', handleDifficultySelect);
    });

    restartButton.addEventListener('click', resetGame);
    
	    resetGame();
	});
	
	// Función para guardar la puntuación
	async function saveScore(userId, score, dificultad, tiempoFinal, idmemorama) {
	    const data = {
	        userId: userId,
	        score: score,
	        dificultad: dificultad,
	        tiempoFinal: tiempoFinal, // Ya está en segundos
	        idmemorama: idmemorama
	    };
	
	    try {
		        const response = await fetch('../controllers/api.php?action=save_score', {
	            method: 'POST',
	            headers: {
	                'Content-Type': 'application/json'
	            },
	            body: JSON.stringify(data)
	        });
	
	        const result = await response.json();
	
	        if (result.success) {
	            console.log('Puntuación de Memorama guardada con éxito:', result.message);
	            return Promise.resolve();
	        } else {
	            console.error('Error al guardar la puntuación de Memorama:', result.message);
	            return Promise.reject(result.message);
	        }
	    } catch (error) {
	        console.error('Error de red al intentar guardar la puntuación de Memorama:', error);
	        return Promise.reject("Error de red.");
	    }
	}
