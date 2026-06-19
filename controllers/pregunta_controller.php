<?php
header('Content-Type: application/json');
require_once '../models/Pregunta.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $id_prueba = $_POST['id_prueba'] ?? 0;
    $enunciado = $_POST['enunciado'] ?? '';
    $tipo_input = $_POST['tipo_input'] ?? '';
    $orden = $_POST['orden'] ?? 1;
    $imagen_url = null; // Por defecto no hay imagen

    if ($id_prueba <= 0 || empty($enunciado) || empty($tipo_input)) {
        echo json_encode(['success' => false, 'message' => 'Faltan datos obligatorios para la pregunta.']);
        exit;
    }

    // Lógica para procesar la imagen (si se subió una)
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $directorio_destino = '../public/uploads/';
        
        // Obtenemos la extensión del archivo (jpg, png, etc.)
        $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        
        // Creamos un nombre único para evitar que se sobreescriban imágenes con el mismo nombre
        $nombre_archivo = uniqid('img_') . '.' . $extension;
        $ruta_fisica = $directorio_destino . $nombre_archivo;

        // Movemos el archivo de la memoria temporal a nuestra carpeta
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_fisica)) {
            // Guardamos la ruta relativa para usarla en el HTML
            $imagen_url = 'uploads/' . $nombre_archivo; 
        }
    }

    $pregunta = new Pregunta();
    $id_nueva_pregunta = $pregunta->crear($id_prueba, $enunciado, $tipo_input, $orden, $imagen_url);
    
    if ($id_nueva_pregunta) {
        echo json_encode([
            'success' => true, 
            'message' => 'Pregunta agregada correctamente.',
            'id_pregunta' => $id_nueva_pregunta
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ocurrió un error al guardar la pregunta.']);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
}
?>