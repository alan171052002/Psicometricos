<?php
require_once '../config/conexion.php';

class Prueba
{
    private $conn;
    private $table_name = "pruebas";

    public function __construct()
    {
        $database = new Conexion();
        $this->conn = $database->getConexion();
    }

    // Método de ejemplo para obtener todas las pruebas
    public function obtenerTodas()
    {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY fecha_creacion DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    // Método para crear una nueva prueba
    public function crear($nombre, $tiempo_limite, $es_evaluable)
    {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nombre, tiempo_limite_minutos, es_evaluable) 
                  VALUES (:nombre, :tiempo_limite, :es_evaluable)";

        $stmt = $this->conn->prepare($query);

        // Limpieza básica de datos
        $nombre = htmlspecialchars(strip_tags($nombre));

        // Enlace de parámetros
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":tiempo_limite", $tiempo_limite, PDO::PARAM_INT);
        $stmt->bindParam(":es_evaluable", $es_evaluable, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
    // Método para obtener todas las pruebas con el conteo de sus preguntas
    public function obtenerResumen()
    {
        $query = "SELECT p.id_prueba, p.nombre, p.tiempo_limite_minutos, p.es_evaluable, p.fecha_creacion,
                         (SELECT COUNT(*) FROM preguntas q WHERE q.id_prueba = p.id_prueba) as total_preguntas 
                  FROM " . $this->table_name . " p 
                  ORDER BY p.fecha_creacion DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        // Devolvemos los resultados como un arreglo de objetos
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
?>