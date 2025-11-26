<?php
    require_once 'app/models/LecturaModel.php';

    class LecturaController {
        private $model;

        public function __construct() {
            $this->model = new LecturaModel();
        }

        public function handleRequest() {
            $action = isset($_GET['action']) ? $_GET['action'] : 'selection';

            switch ($action) {
                case 'selection':
                    $this->showSelection();
                    break;
                case 'read':
                    $this->readHistoria();
                    break;
                default:
                    $this->showSelection();
                    break;
            }
        }

        private function showSelection() {
            $historias = $this->model->getHistorias();
            // La vista de selección usará la variable $historias
            include 'app/views/lectura_selection.php';
        }

        private function readHistoria() {
            $id = isset($_GET['id']) ? $_GET['id'] : null;
            if ($id) {
                $historia = $this->model->getHistoria($id);
                if ($historia) {
                    // La vista de lectura usará la variable $historia
                    include 'app/views/lectura_historia.php';
                    return;
                }
            }
            // Si no se encuentra, redirigir a la selección
            $this->showSelection();
        }
    }


?>
