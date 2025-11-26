
class AhorcadoModel {
    constructor(dificultad) {
        this.dificultad = dificultad;
        this.palabras = [];
        this.palabraActual = '';
        this.idAhorcadoActual = null;
        this.categoriaActual = '';
        this.palabraOculta = [];
        this.letrasAdivinadas = new Set();
        this.intentosMaximos = 6;
        this.intentosRestantes = this.intentosMaximos;
        this.juegoTerminado = false;
    }

    async cargarPalabras() {
        try {
          const response = await fetch("api.php?dificultad=" + this.dificultad);
            if (!response.ok) {
                throw new Error('Error al cargar las palabras.');
            }
            this.palabras = await response.json();
            if (this.palabras.length === 0) {
                throw new Error('No se encontraron palabras para esta dificultad.');
            }
            this.seleccionarNuevaPalabra();
            return true;
        } catch (error) {
            console.error("Error en cargarPalabras:", error);
            return false;
        }
    }

    seleccionarNuevaPalabra() {
        if (this.palabras.length === 0) {
            console.error("No hay palabras disponibles.");
            return;
        }
        const indice = Math.floor(Math.random() * this.palabras.length);
        const palabraData = this.palabras[indice];
        this.palabraActual = palabraData.respuesta.toUpperCase();
        this.categoriaActual = palabraData.clasificacion;
        this.idAhorcadoActual = palabraData.idahorcado;
        this.palabraOculta = Array(this.palabraActual.length).fill('_');
        this.letrasAdivinadas = new Set();
        this.intentosRestantes = this.intentosMaximos;
        this.juegoTerminado = false;
        
        // Remover la palabra para no repetirla en la misma sesión
        this.palabras.splice(indice, 1);
    }

    intentarLetra(letra) {
        if (this.juegoTerminado || this.letrasAdivinadas.has(letra)) {
            return { estado: 'ya_intentada', palabraOculta: this.palabraOculta, intentos: this.intentosRestantes };
        }

        this.letrasAdivinadas.add(letra);
        let acierto = false;

        for (let i = 0; i < this.palabraActual.length; i++) {
            if (this.palabraActual[i] === letra) {
                this.palabraOculta[i] = letra;
                acierto = true;
            }
        }

        if (!acierto) {
            this.intentosRestantes--;
        }

        this.verificarEstadoJuego();

        return { 
            estado: acierto ? 'acierto' : 'fallo', 
            palabraOculta: this.palabraOculta, 
            intentos: this.intentosRestantes,
            juegoTerminado: this.juegoTerminado,
            palabraCompleta: this.palabraActual
        };
    }

    verificarEstadoJuego() {
        if (this.palabraOculta.join('') === this.palabraActual) {
            this.juegoTerminado = true;
            return 'ganado';
        } else if (this.intentosRestantes <= 0) {
            this.juegoTerminado = true;
            return 'perdido';
        }
        return 'en_curso';
    }

    getPalabraOculta() {
        return this.palabraOculta.join(' ');
    }

    getCategoria() {
        return this.categoriaActual;
    }

    getIntentosRestantes() {
        return this.intentosRestantes;
    }

    getIntentosMaximos() {
        return this.intentosMaximos;
    }

    getJuegoTerminado() {
        return this.juegoTerminado;
    }
    
    getLetrasAdivinadas() {
        return this.letrasAdivinadas;
    }
    
    getPalabrasRestantes() {
        return this.palabras.length;
    }
    
    getDificultad() {
        return this.dificultad;
    }
    
    getIdAhorcado() {
        return this.idAhorcadoActual;
    }
}
