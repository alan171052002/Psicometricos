<?php
require_once '../config/conexion.php';

class Opcion
{
    private $conn;
    private $table_name = "opciones_respuesta";

    public function __construct()
    {
        $database = new Conexion();
        $this->conn = $database->getConexion();
    }

    // Método para crear una nueva opción
    public function crear($id_pregunta, $texto_opcion, $es_correcta, $valor_puntos)
    {
        $query = "INSERT INTO " . $this->table_name . " 
                  (id_pregunta, texto_opcion, es_correcta, valor_puntos) 
                  VALUES (:id_pregunta, :texto_opcion, :es_correcta, :valor_puntos)";

        $stmt = $this->conn->prepare($query);

        // Limpieza básica
        $texto_opcion = htmlspecialchars(strip_tags($texto_opcion));

        // Enlace de parámetros
        $stmt->bindParam(":id_pregunta", $id_pregunta, PDO::PARAM_INT);
        $stmt->bindParam(":texto_opcion", $texto_opcion);
        $stmt->bindParam(":es_correcta", $es_correcta, PDO::PARAM_INT);
        $stmt->bindParam(":valor_puntos", $valor_puntos, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
    public function obtenerPorPregunta($id_pregunta)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_pregunta = :id_pregunta"; // Verifica si en tu BD es id_pregunta o id_preguntas
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_pregunta", $id_pregunta, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    // Método para obtener los puntos de una opción específica
    public function obtenerPuntos($id_opcion) {
        $query = "SELECT valor_puntos FROM " . $this->table_name . " WHERE id_opcion = :id_opcion";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_opcion", $id_opcion, PDO::PARAM_INT);
        $stmt->execute();
        
        if ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
            return $row->valor_puntos;
        }
        return 0; // Si no existe o hay error, vale 0 puntos
    }
}
?>