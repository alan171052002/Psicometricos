<?php
header('Content-Type: application/json');
require_once '../models/Opcion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $id_pregunta = $_POST['id_pregunta'] ?? 0;
    $texto_opcion = $_POST['texto_opcion'] ?? '';
    $es_correcta = $_POST['es_correcta'] ?? 0;
    $valor_puntos = $_POST['valor_puntos'] ?? 0;

    // Validación
    if ($id_pregunta <= 0 || empty($texto_opcion)) {
        echo json_encode(['success' => false, 'message' => 'El texto de la opción es obligatorio.']);
        exit;
    }

    $opcion = new Opcion();
    
    if ($opcion->crear($id_pregunta, $texto_opcion, $es_correcta, $valor_puntos)) {
        echo json_encode(['success' => true, 'message' => 'Opción guardada correctamente.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al guardar en la base de datos.']);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
}
?>