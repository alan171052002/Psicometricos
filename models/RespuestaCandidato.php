<?php
require_once '../config/conexion.php';

class RespuestaCandidato {
    private $conn;
    private $table_name = "respuestas_candidato";

    public function __construct() {
        $database = new Conexion();
        $this->conn = $database->getConexion();
    }

    public function guardar($id_candidato, $id_pregunta, $id_opcion_seleccionada, $respuesta_texto, $puntos_obtenidos) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (id_candidato, id_pregunta, id_opcion_seleccionada, respuesta_texto, puntos_obtenidos) 
                  VALUES (:id_candidato, :id_pregunta, :id_opcion_seleccionada, :respuesta_texto, :puntos_obtenidos)";
        
        $stmt = $this->conn->prepare($query);

        // Si la pregunta no tiene opción seleccionada (es de texto), pasamos NULL
        $id_opcion_val = ($id_opcion_seleccionada > 0) ? $id_opcion_seleccionada : null;
        
        // Si no hay texto, pasamos NULL
        $texto_val = !empty($respuesta_texto) ? htmlspecialchars(strip_tags($respuesta_texto)) : null;

        $stmt->bindParam(":id_candidato", $id_candidato, PDO::PARAM_INT);
        $stmt->bindParam(":id_pregunta", $id_pregunta, PDO::PARAM_INT);
        $stmt->bindParam(":id_opcion_seleccionada", $id_opcion_val, PDO::PARAM_INT);
        $stmt->bindParam(":respuesta_texto", $texto_val);
        $stmt->bindParam(":puntos_obtenidos", $puntos_obtenidos, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
?>