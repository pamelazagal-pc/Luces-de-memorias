<?php

    class LecturaModel {
        
        public function getHistorias() {
            /*Segmentación de los libros para su mejor manejo en rutas*/
            return [
                [
                    'id' => 1,
                    'titulo' => 'La Ardilla Bailarina y la Nuez Mágica',
                    'resumen' => 'Un cuento sobre el libre albedrío y el descanso. Chispita la ardilla encuentra una nuez mágica que la obliga a bailar sin parar.',
                    'imagen' => 'imagen_ardilla_bailarina.png',
                    'pdf' => 'ardilla_bailarina.pdf',
                    'html' => 'ardilla_bailarina.html'
                ],
                [
                    'id' => 2,
                    'titulo' => 'El Dragón que Perdió su Fuego',
                    'resumen' => 'Un cuento sobre la bondad y el verdadero poder. Ferdinand el dragón pierde su fuego y debe realizar tres actos de bondad para recuperarlo.',
                    'imagen' => 'imagen_dragon_sin_fuego.png',
                    'pdf' => 'dragon_sin_fuego.pdf',
                    'html' => 'dragon_fuego.html'
                ],
                [
                    'id' => 3,
                    'titulo' => 'El Erizo que No Sabía Compartir',
                    'resumen' => 'Un cuento de amistad y generosidad. Púas el erizo aprende que un tesoro compartido se multiplica en felicidad.',
                    'imagen' => 'imagen_erizo_compartir.png',
                    'pdf' => 'erizo_compartir.pdf',
                    'html' => 'erizo_compartir.html'
                ],
                [
                    'id' => 4,
                    'titulo' => 'El Pez que Quería ser Pájaro',
                    'resumen' => 'Un cuento sobre aceptar quién eres y encontrar la belleza en tu propia naturaleza.',
                    'imagen' => 'imagen_pez_pajaro.png',
                    'pdf' => 'pez_pajaro.pdf',
                    'html' => 'pez_pajaro.html'
                ]
            ];
        }

        public function getHistoria($id) {
            $historias = $this->getHistorias();
            foreach ($historias as $historia) {
                // Convertir el ID a string para la comparación si es necesario, o asegurar que el ID en historias.php sea string
                if ((string)$historia['id'] === (string)$id) {
                    // Usaremos el campo 'resumen' como contenido para simplificar, o podrías cargar el contenido real aquí.
                    $historia['contenido'] = $historia['resumen'];
                    return $historia;
                }
            }
            return null;
        }
    }
?>
