<?php
session_start();
require_once '../models/RespuestaCandidato.php';
require_once '../models/Opcion.php';

// Verificamos que venga por POST y que la sesión exista
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['id_candidato'])) {
    
    $id_candidato = $_SESSION['id_candidato'];
    $id_prueba = $_POST['id_prueba'] ?? 0;
    
    $modeloRespuesta = new RespuestaCandidato();
    $modeloOpcion = new Opcion();
    foreach ($_POST as $key => $value) {
        
        // 1. Si es una pregunta de Opción Múltiple o Checkbox (pregunta_X)
        if (strpos($key, 'pregunta_') === 0) {
            $id_pregunta = str_replace('pregunta_', '', $key);
            
            // Si es un checkbox, $value será un Array
            if (is_array($value)) {
                foreach ($value as $id_opcion) {
                    $puntos = $modeloOpcion->obtenerPuntos($id_opcion);
                    $modeloRespuesta->guardar($id_candidato, $id_pregunta, $id_opcion, null, $puntos);
                }
            } else {
                // Si es un radio, $value es un solo ID
                $puntos = $modeloOpcion->obtenerPuntos($value);
                $modeloRespuesta->guardar($id_candidato, $id_pregunta, $value, null, $puntos);
            }
        }
        
        // 2. Si es una pregunta de Texto Abierto (respuesta_X)
        elseif (strpos($key, 'respuesta_') === 0) {
            $id_pregunta = str_replace('respuesta_', '', $key);
            $texto_respuesta = trim($value);
            
            if (!empty($texto_respuesta)) {
                // Las de texto abierto no se evalúan automáticamente (0 puntos por defecto)
                $modeloRespuesta->guardar($id_candidato, $id_pregunta, 0, $texto_respuesta, 0);
            }
        }
    }

    session_destroy();
    
    header("Location: ../public/finalizado.php");
    exit;

} else {
    header("Location: ../public/index.php");
    exit;
}
?>