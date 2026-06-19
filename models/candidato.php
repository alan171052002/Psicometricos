<?php
require_once '../config/conexion.php';

class Candidato {
    private $conn;
    private $table_name = "candidatos";

    public function __construct() {
        $database = new Conexion();
        $this->conn = $database->getConexion();
    }

    // Método para registrar al candidato y devolver su ID
    public function registrar($nombre_completo, $email) {
        $query = "INSERT INTO " . $this->table_name . " (nombre_completo, email) VALUES (:nombre, :email)";
        
        $stmt = $this->conn->prepare($query);

        // Limpieza de datos
        $nombre_completo = htmlspecialchars(strip_tags($nombre_completo));
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        
        $stmt->bindParam(":nombre", $nombre_completo);
        $stmt->bindParam(":email", $email);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }
}
?>