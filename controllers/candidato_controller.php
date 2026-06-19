<?php
// Iniciamos la sesión para poder guardar el ID del candidato
session_start();
header('Content-Type: application/json');
require_once '../models/Candidato.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $nombre = $_POST['nombre_completo'] ?? '';
    $email = $_POST['email'] ?? '';

    // Validar formato de email y que el nombre no esté vacío
    if (empty($nombre) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Por favor ingresa un nombre y un correo válido.']);
        exit;
    }

    $candidato = new Candidato();
    $id_candidato = $candidato->registrar($nombre, $email);
    
    if ($id_candidato) {
        // Guardamos el ID en la sesión del navegador
        $_SESSION['id_candidato'] = $id_candidato;
        $_SESSION['nombre_candidato'] = $nombre;

        echo json_encode(['success' => true, 'message' => 'Registro exitoso. Preparando prueba...']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al registrar en el sistema.']);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
}
?>