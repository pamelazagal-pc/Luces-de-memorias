<?php

class WordModel {
    private $conn;
    private $table_name = "anagrama";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Método para obtener todas las palabras
    public function readAll() {
        $query = "SELECT idanagrama, respuesta, grupo, dificultad FROM " . $this->table_name . " ORDER BY idanagrama DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt; // El controlador se encargará de obtener los resultados
    }

    // Método para obtener una palabra por ID
    public function readOne($id) {
        $query = "SELECT idanagrama, respuesta, grupo, dificultad FROM " . $this->table_name . " WHERE idanagrama = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Método para insertar una nueva palabra
    public function create($respuesta, $grupo, $dificultad) {
        $query = "INSERT INTO " . $this->table_name . " (respuesta, grupo, dificultad) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $respuesta = htmlspecialchars(strip_tags($respuesta));
        $grupo = htmlspecialchars(strip_tags($grupo));
        $dificultad = htmlspecialchars(strip_tags($dificultad));

        // Vincular valores
        $stmt->bind_param("ssi", $respuesta, $grupo, $dificultad);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para actualizar una palabra
    public function update($id, $respuesta, $grupo, $dificultad) {
        $query = "UPDATE " . $this->table_name . " SET respuesta = ?, grupo = ?, dificultad = ? WHERE idanagrama = ?";
        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $respuesta = htmlspecialchars(strip_tags($respuesta));
        $grupo = htmlspecialchars(strip_tags($grupo));
        $dificultad = htmlspecialchars(strip_tags($dificultad));

        // Vincular valores
        $stmt->bind_param("ssii", $respuesta, $grupo, $dificultad, $id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para eliminar una palabra
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE idanagrama = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
