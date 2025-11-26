
class AnagramaModel {
    constructor() {
        this.currentWord = null;
        this.scrambledWord = null;
        this.currentGroup = null;
        this.currentWordId = null; // ID de la palabra actual
    }

    // Función para obtener una palabra aleatoria según la dificultad desde la base de datos
    async getWordByDifficulty(difficulty) {
        try {
            // La ruta al endpoint API
            const apiPath = '../controllers/api.php?dificultad=' + difficulty;
            const response = await fetch(apiPath);
            
            if (!response.ok) {
                throw new Error('Error al cargar las palabras: ' + response.statusText);
            }

            const words = await response.json();

            if (words.length === 0) {
                return null;
            }

            // Seleccionar una palabra aleatoria de las devueltas
            const randomIndex = Math.floor(Math.random() * words.length);
            const selectedWord = words[randomIndex];

            this.currentWord = selectedWord.respuesta.toUpperCase();
            this.currentGroup = selectedWord.grupo;
            this.currentWordId = selectedWord.idanagrama; // Guardar el ID
            this.scrambledWord = this.scrambleWord(this.currentWord);

            return {
                scrambled: this.scrambledWord,
                group: this.currentGroup,
                wordId: this.currentWordId
            };

        } catch (error) {
            console.error("Error en getWordByDifficulty:", error);
            return null;
        }
    }

    // Función para desordenar las letras de una palabra
    scrambleWord(word) {
        let array = word.split('');
        for (let i = array.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [array[i], array[j]] = [array[j], array[i]];
        }
        return array.join('');
    }

    // Función para verificar si la respuesta del usuario es correcta
    checkAnswer(userAnswer) {
        return userAnswer.toUpperCase() === this.currentWord;
    }
}
