const memoryModel = (function() {
    const ALL_CARD_VALUES = [
        '🍎', '🍌', '🍒', '🍇', '🍉', '🍓', '🥝', '🍍', 
        '🍊', '🍋', '🥭', '🥥', '🍑', '🍐', '🍏', '🍈'
    ];
    
    const DIFFICULTY_PAIRS = {
        'easy': 8,
        'medium': 12,
        'hard': 16
    };

    // La puntuación ahora se calcula en el controlador en base al tiempo.
    // Se mantiene el conteo de movimientos para mostrarlo al usuario.
    const SCORE_RANGES = {}; // Se mantiene la constante pero vacía para evitar errores de referencia.

    let state = {
        cards: [],
        selectedCards: [],
        matchedPairs: 0,
        moves: 0,
        isProcessing: false,
        totalPairs: 0,
        difficulty: null
    };

    function initializeBoard() {
        const numPairs = DIFFICULTY_PAIRS[state.difficulty] || 8;

        state.cards = [];
        state.selectedCards = [];
        state.matchedPairs = 0;
        state.moves = 0;
        state.isProcessing = false;
        state.totalPairs = numPairs;

        const currentCardValues = ALL_CARD_VALUES.slice(0, numPairs);
        let values = [...currentCardValues, ...currentCardValues];

        // Barajar
        for (let i = values.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [values[i], values[j]] = [values[j], values[i]];
        }

        for (let i = 0; i < values.length; i++) {
            state.cards.push({
                id: i,
                value: values[i],
                isFlipped: false,
                isMatched: false
            });
        }
    }

    return {
        setDifficulty: (level) => {
            state.difficulty = level;
        },
        startGame: () => {
            initializeBoard();
        },
        getCards: () => state.cards,
        getTotalPairs: () => state.totalPairs,
        getMatchedPairs: () => state.matchedPairs,
        getMoves: () => state.moves,
        isProcessing: () => state.isProcessing,
        setProcessing: (status) => { state.isProcessing = status; },
        
        resetGame: () => {
            state.cards = [];
            state.selectedCards = [];
            state.matchedPairs = 0;
            state.moves = 0;
            state.isProcessing = false;
            state.totalPairs = 0;
            state.difficulty = null;
        },

        flipCard: (cardId) => {
            const card = state.cards.find(c => c.id === cardId);
            
            if (state.isProcessing || card.isFlipped || card.isMatched || state.selectedCards.length >= 2) {
                return false;
            }

            card.isFlipped = true;
            state.selectedCards.push(cardId);
            
            if (state.selectedCards.length === 2) {
                state.moves++;
            }
            
            return true;
        },

        checkForMatch: () => {
            if (state.selectedCards.length !== 2) return false;

            const [id1, id2] = state.selectedCards;
            const card1 = state.cards.find(c => c.id === id1);
            const card2 = state.cards.find(c => c.id === id2);

            if (card1.value === card2.value) {
                card1.isMatched = true;
                card2.isMatched = true;
                state.matchedPairs++;
                state.selectedCards = [];
                return true;
            } else {
                return false;
            }
        },

        unflipCards: () => {
            state.selectedCards.forEach(id => {
                const card = state.cards.find(c => c.id === id);
                if (card && !card.isMatched) {
                    card.isFlipped = false;
                }
            });
            state.selectedCards = [];
        },

        isGameOver: () => state.matchedPairs === state.totalPairs,

        getSelectedCardsIds: () => state.selectedCards,

        // calculateScore: Ya no se usa, la puntuación se calcula por tiempo en el controlador.
	        // Se mantiene la función para evitar errores de referencia si se usa en otro lugar, pero se devuelve 0.
	        calculateScore: () => 0,
	        
	        getDifficultyValue: () => {
	            switch(state.difficulty) {
	                case 'easy':
	                    return 1;
	                case 'medium':
	                    return 2;
	                case 'hard':
	                    return 3;
	                default:
	                    return 1;
	            }
	        }
	    };
	})();
