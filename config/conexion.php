<?php
class Conexion {
    // Configuración de la base de datos
    private $host = 'localhost';
    private $db_name = 'psicometricos'; // Cambia esto por el nombre real de tu BD
    private $username = 'root';            // Tu usuario de MySQL
    private $password = '';                // Tu contraseña de MySQL
    public $conn;

    // Método para obtener la conexión
    public function getConexion() {
        $this->conn = null;

        try {
            // Se establece la conexión y se fuerza el uso de caracteres UTF-8
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            
            // Configurar PDO para que lance excepciones cuando ocurra un error
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Configurar el modo de obtención de datos por defecto a Objetos (opcional, pero muy cómodo)
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
            
        } catch(PDOException $exception) {
            // En producción, es mejor guardar esto en un log de errores en lugar de imprimirlo
            echo "Error de conexión a la base de datos: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>