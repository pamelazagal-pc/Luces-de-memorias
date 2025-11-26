<?php

class WordModel {
    private $conn;
    private $table_name = "ahorcado";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Método para obtener todas las palabras
    public function readAll() {
        $query = "SELECT idahorcado, respuesta, clasificacion, dificultad FROM " . $this->table_name . " ORDER BY idahorcado DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt; // El controlador se encargará de obtener los resultados
    }

    // Método para obtener una palabra por ID
    public function readOne($id) {
        $query = "SELECT idahorcado, respuesta, clasificacion, dificultad FROM " . $this->table_name . " WHERE idahorcado = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Método para insertar una nueva palabra
    public function create($respuesta, $clasificacion, $dificultad) {
        $query = "INSERT INTO " . $this->table_name . " (respuesta, clasificacion, dificultad) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $respuesta = htmlspecialchars(strip_tags($respuesta));
        $clasificacion = htmlspecialchars(strip_tags($clasificacion));
        $dificultad = htmlspecialchars(strip_tags($dificultad));

        // Vincular valores
        $stmt->bind_param("ssi", $respuesta, $clasificacion, $dificultad);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para actualizar una palabra
    public function update($id, $respuesta, $clasificacion, $dificultad) {
        $query = "UPDATE " . $this->table_name . " SET respuesta = ?, clasificacion = ?, dificultad = ? WHERE idahorcado = ?";
        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $respuesta = htmlspecialchars(strip_tags($respuesta));
        $clasificacion = htmlspecialchars(strip_tags($clasificacion));
        $dificultad = htmlspecialchars(strip_tags($dificultad));

        // Vincular valores
        $stmt->bind_param("ssii", $respuesta, $clasificacion, $dificultad, $id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para eliminar una palabra
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE idahorcado = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
