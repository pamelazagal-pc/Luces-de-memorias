const gameModel = (function() {
    let state = {
        totalDifferences: 0,
        gameActive: false,
        timerInterval: null,
        difficulty: null
    };
    
    const DIFFICULTY_MAP = {
        'easy': { count: 5, details: ["los ojos", "el  cometa", "el pelo", "la nube de abajo", "dirección del cohete"] },
        'medium': { count: 10, details: ["Sombrero de la mariposa", "color de la hoja", "cantidad de pelo en las orejas", "manchas en la mariquita", "número flores el tallo", "cantidad de lineas de la bellota", "combra de la manzana", "color de las antenas de la mariquita", "hoja de la pera", "cantidad de lineas en la hoja roja"] },
        'hard': { count: 15, details: ["vestido roto", "grieta en la pared", "taza en mesita", "flor azul del árbola", "flor morada en el jarrón", "el zapato", "hoja en la maceta verde en extremo derecho", "cambio de color de amarillo en maceta rosa derecha", "mantek de la mesa roto", "taza en la mesita pequeña", "pata de la mesa pequeña", "flor de la maceta desaparece", "maceta del piso rota", "barrote del barandal de color azul"] }
    };

    const IMAGE_MAP = {
        'easy': {
            base: '../../media/img/dif_5.jpg', 
            diff: '../../media/img/dif_5.2.jpg'
        },
        'medium': {
            base: '../../media/img/dif_10_1.jpg',
            diff: '../../media/img/dif_10_2.jpg'
        },
        'hard': {
            base: '../../media/img/dif_15.jpg',
            diff: '../../media/img/dif_15_1.jpg'
        }
    };

    return {
        getState: () => state,
        setDifficulty: (level) => {
            state.difficulty = level;
            state.totalDifferences = DIFFICULTY_MAP[level] ? DIFFICULTY_MAP[level].count : 0;
        },
        getImagePaths: (level) => IMAGE_MAP[level] || IMAGE_MAP['easy'],
        isGameActive: () => state.gameActive,
        setGameActive: (active) => { state.gameActive = active; },
        getTotalDifferences: () => state.totalDifferences,
        getDifferenceDetails: (level) => DIFFICULTY_MAP[level] ? DIFFICULTY_MAP[level].details : [],
        setTimerInterval: (interval) => { state.timerInterval = interval; },
        clearTimerInterval: () => { 
            if (state.timerInterval) {
                clearInterval(state.timerInterval);
                state.timerInterval = null;
            }
        },
        reset: () => {
            state.totalDifferences = 0;
            state.gameActive = false;
            state.difficulty = null;
            gameModel.clearTimerInterval();
        }
    };
})();
