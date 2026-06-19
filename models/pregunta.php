<?php
require_once '../config/conexion.php';

class Pregunta
{
    private $conn;
    private $table_name = "preguntas";

    public function __construct()
    {
        $database = new Conexion();
        $this->conn = $database->getConexion();
    }

    // Método para crear una nueva pregunta
    public function crear($id_prueba, $enunciado, $tipo_input, $orden, $imagen_url = null)
    {
        $query = "INSERT INTO " . $this->table_name . " 
                  (id_prueba, enunciado, tipo_input, orden, imagen_url) 
                  VALUES (:id_prueba, :enunciado, :tipo_input, :orden, :imagen_url)";

        $stmt = $this->conn->prepare($query);

        $enunciado = htmlspecialchars(strip_tags($enunciado));
        $tipo_input = htmlspecialchars(strip_tags($tipo_input));

        $stmt->bindParam(":id_prueba", $id_prueba, PDO::PARAM_INT);
        $stmt->bindParam(":enunciado", $enunciado);
        $stmt->bindParam(":tipo_input", $tipo_input);
        $stmt->bindParam(":orden", $orden, PDO::PARAM_INT);
        $stmt->bindParam(":imagen_url", $imagen_url);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }
    public function obtenerPorPrueba($id_prueba)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_prueba = :id_prueba ORDER BY orden ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_prueba", $id_prueba, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
?>