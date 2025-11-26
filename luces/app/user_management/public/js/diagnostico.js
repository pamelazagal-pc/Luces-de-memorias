
const preguntas = [
    "¿Con qué frecuencia sientes que tu memoria te falla en tareas cotidianas (recordar nombres, citas)?",
    "En una escala del 1 al 5, ¿qué tan rápido te adaptas a las reglas de un juego nuevo?",
    "¿Qué tan concentrado te sientes al realizar una actividad que requiere atención sostenida (lectura, rompecabezas)?",
    "¿Qué tan fácil te resulta recordar una secuencia de pasos o instrucciones complejas?",
    "¿Qué tan a menudo buscas activamente juegos o ejercicios para 'entrenar' tu cerebro?"
];

const niveles = [
    { nombre: "Fácil", rangoMin: 5, rangoMax: 10, mensaje: "Tu nivel recomendado es **Fácil**. Te sugerimos comenzar con juegos que refuercen las bases de la memoria y la atención de forma lúdica." },
    { nombre: "Medio", rangoMin: 11, rangoMax: 18, mensaje: "Tu nivel recomendado es **Medio**. Estás listo para desafíos que requieran un poco más de concentración y velocidad de procesamiento." },
    { nombre: "Difícil", rangoMin: 19, rangoMax: 25, mensaje: "Tu nivel recomendado es **Difícil**. Tienes una gran capacidad de memoria y concentración. ¡Acepta los retos más complejos!" }
];

// Función para crear y mostrar la notificación pop-up (se usará en index.html)
function mostrarNotificacionPopUp(nivel) {
    const popUpHTML = `
        <div id="resultado-popup" class="fixed top-4 right-4 bg-green-500 text-white p-4 rounded-lg shadow-xl z-50 transition-opacity duration-500 ease-in-out opacity-0">
            <h4 class="font-bold text-lg mb-1">¡Diagnóstico Completo!</h4>
            <p>${nivel.mensaje.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')}</p>
            <button onclick="document.getElementById('resultado-popup').remove()" class="absolute top-1 right-2 text-white opacity-70 hover:opacity-100 text-xl leading-none">&times;</button>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', popUpHTML);
    
    // Forzar el reflow para que la transición funcione
    setTimeout(() => {
        const popup = document.getElementById('resultado-popup');
        if (popup) {
            popup.classList.remove('opacity-0');
        }
    }, 10);

    // Ocultar automáticamente después de 8 segundos
    setTimeout(() => {
        const popup = document.getElementById('resultado-popup');
        if (popup) {
            popup.classList.add('opacity-0');
            setTimeout(() => popup.remove(), 500);
        }
    }, 8000);
}

// Lógica para la página de diagnóstico (diagnostico.html)
function iniciarDiagnosticoPage() {
    const preguntasContainer = document.getElementById('preguntas-container');
    const diagnosticoForm = document.getElementById('diagnostico-form');

    if (preguntasContainer) {
        // Inyectar las preguntas en el contenedor
        preguntasContainer.innerHTML = preguntas.map((pregunta, index) => `
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">${index + 1}. ${pregunta}</label>
                <div class="flex justify-between items-center space-x-2">
                    <span class="text-xs text-gray-500">1 (Bajo)</span>
                    ${[1, 2, 3, 4, 5].map(valor => `
                        <input type="radio" name="pregunta${index + 1}" value="${valor}" class="form-radio h-4 w-4 text-blue-600" required>
                    `).join('')}
                    <span class="text-xs text-gray-500">5 (Alto)</span>
                </div>
            </div>
        `).join('');
    }

    if (diagnosticoForm) {
        // Agregar el listener para el envío del formulario
        diagnosticoForm.addEventListener('submit', function(event) {
            event.preventDefault();
            
            let puntuacionTotal = 0;
            let todasRespondidas = true;

            for (let i = 1; i <= preguntas.length; i++) {
                const radios = document.getElementsByName(`pregunta${i}`);
                let valor = 0;
                for (const radio of radios) {
                    if (radio.checked) {
                        valor = parseInt(radio.value);
                        break;
                    }
                }
                
                if (valor === 0) {
                    todasRespondidas = false;
                    break;
                }
                
                // Lógica de puntuación:
                // Pregunta 1 (falla de memoria): 1 (Nunca) es 5 puntos, 5 (Siempre) es 1 punto.
                if (i === 1) {
                    puntuacionTotal += (6 - valor); 
                } else {
                    // Preguntas 2-5: 5 es 5 puntos, 1 es 1 punto.
                    puntuacionTotal += valor;
                }
            }

	            if (!todasRespondidas) {
	                alert("Por favor, responde todas las preguntas antes de continuar.");
	                return;
	            }
	
	            // Obtener las respuestas individuales
	            const respuestas = {};
	            for (let i = 1; i <= preguntas.length; i++) {
	                const radios = document.getElementsByName(`pregunta${i}`);
	                for (const radio of radios) {
	                    if (radio.checked) {
	                        respuestas[`p${i}`] = parseInt(radio.value);
	                        break;
	                    }
	                }
	            }
	
	            // Determinar el nivel
	            const nivelRecomendado = niveles.find(nivel => 
	                puntuacionTotal >= nivel.rangoMin && puntuacionTotal <= nivel.rangoMax
	            );
	
	            // 1. Guardar el nivel y la bandera de realización en localStorage
	            localStorage.setItem('nivelUsuario', nivelRecomendado.nombre);
	            localStorage.setItem('diagnosticoRealizado', 'true');
	            localStorage.setItem('mostrarPopUp', 'true');
	
// 2. Enviar datos al servidor (POST tradicional)
		            // El formulario ya tiene el action y method correctos.
		            // Solo necesitamos agregar los campos ocultos para las respuestas.
		            
		            // Agregar campos ocultos al formulario para las respuestas
		            for (const key in respuestas) {
		                const input = document.createElement('input');
		                input.type = 'hidden';
		                input.name = key;
		                input.value = respuestas[key];
		                diagnosticoForm.appendChild(input);
		            }
		            
		            // Permitir el envío del formulario
		            diagnosticoForm.submit();
		            
        });
    }
}

// Lógica para la página principal (index.html)
function iniciarMainPage() {
    const mostrarPopUpFlag = localStorage.getItem('mostrarPopUp');
    const nivelGuardado = localStorage.getItem('nivelUsuario');

    if (mostrarPopUpFlag === 'true' && nivelGuardado) {
        // Buscar el objeto de nivel para obtener el mensaje
        const nivelObj = niveles.find(n => n.nombre === nivelGuardado);
        
        if (nivelObj) {
             // Mostrar el pop-up con el nivel guardado
             mostrarNotificacionPopUp(nivelObj);
        }
        
        // Limpiar la bandera para que no se muestre en recargas posteriores
        localStorage.removeItem('mostrarPopUp');
    }
}


// Iniciar el proceso cuando el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', function() {
// Detectar si estamos en la página de diagnóstico o en la principal
	if (window.location.pathname.includes('diagnostico.php')) {
		iniciarDiagnosticoPage();
	} else if (window.location.pathname.endsWith('index.php') || window.location.pathname.endsWith('/')) {
		iniciarMainPage();
	}
});
