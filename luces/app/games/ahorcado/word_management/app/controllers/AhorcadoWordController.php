<?php

include_once "app/models/WordModel.php";

class AhorcadoWordController {
    private $model;

    public function __construct($db) {
        $this->model = new WordModel($db);
    }

    // Muestra la lista de palabras
    public function consultarPalabras() {
        $stmt = $this->model->readAll();
        $result = $stmt->get_result();
        $palabras = $result->fetch_all(MYSQLI_ASSOC);
        $num = count($palabras);

        include 'app/views/consult.php';
    }

    // Muestra el formulario para insertar una nueva palabra
    public function showInsertForm() {
        include 'app/views/form_insert.php';
    }

    // Inserta una nueva palabra
    public function insertarPalabra() {
        if (isset($_POST['respuesta']) && isset($_POST['clasificacion']) && isset($_POST['dificultad'])) {
            $respuesta = $_POST['respuesta'];
            $clasificacion = $_POST['clasificacion'];
            $dificultad = $_POST['dificultad'];

            if ($this->model->create($respuesta, $clasificacion, $dificultad)) {
                header("Location: index.php?action=consultar&message=Registro Exitoso");
                exit();
            } else {
                echo "Error al insertar la palabra.";
            }
        } else {
            echo "Datos incompletos para la inserción.";
        }
    }

    // Muestra el formulario para editar una palabra existente
    public function showEditForm($id) {
        $palabra = $this->model->readOne($id);
        if ($palabra) {
            include 'app/views/form_edit.php';
        } else {
            echo "Palabra no encontrada.";
        }
    }

    // Actualiza una palabra existente
    public function actualizarPalabra() {
        if (isset($_POST['id']) && isset($_POST['respuesta']) && isset($_POST['clasificacion']) && isset($_POST['dificultad'])) {
            $id = $_POST['id'];
            $respuesta = $_POST['respuesta'];
            $clasificacion = $_POST['clasificacion'];
            $dificultad = $_POST['dificultad'];

            if ($this->model->update($id, $respuesta, $clasificacion, $dificultad)) {
                header("Location: index.php?action=consultar&message=Actualización Exitosa");
                exit();
            } else {
                echo "Error al actualizar la palabra.";
            }
        } else {
            echo "Datos incompletos para la actualización.";
        }
    }

    // Elimina una palabra
    public function eliminarPalabra($id) {
        if ($this->model->delete($id)) {
            header("Location: index.php?action=consultar&message=Eliminación Exitosa");
            exit();
        } else {
            echo "Error al eliminar la palabra.";
        }
    }
}
?>
