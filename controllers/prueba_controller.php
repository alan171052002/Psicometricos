<?php
header('Content-Type: application/json');

require_once '../models/Prueba.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Recibimos los datos del formulario
    $nombre = $_POST['nombre'] ?? '';
    $tiempo_limite = $_POST['tiempo_limite'] ?? 0;
    $es_evaluable = $_POST['es_evaluable'] ?? 0;

    if (empty($nombre) || $tiempo_limite <= 0) {
        echo json_encode(['success' => false, 'message' => 'Faltan datos obligatorios o el tiempo no es válido.']);
        exit;
    }

    $prueba = new Prueba();
    
    if ($prueba->crear($nombre, $tiempo_limite, $es_evaluable)) {
        // Respuesta exitosa
        echo json_encode(['success' => true, 'message' => 'Prueba creada correctamente.']);
    } else {
        // Error en la base de datos
        echo json_encode(['success' => false, 'message' => 'Ocurrió un error al guardar en la base de datos.']);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
}
?>