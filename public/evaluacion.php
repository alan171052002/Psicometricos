<?php
session_start();
if (!isset($_SESSION['id_candidato'])) {
    header("Location: index.php");
    exit;
}

require_once '../config/conexion.php';
require_once '../models/Prueba.php';
require_once '../models/Pregunta.php';
require_once '../models/Opcion.php';

$id_prueba = $_GET['id_prueba'] ?? null;

if (!$id_prueba) {
    echo "<div style='text-align:center; padding: 50px; font-family: sans-serif;'><h2>Error</h2><p>No se especificó qué prueba vas a realizar.</p></div>";
    exit;
}

$modeloPrueba = new Prueba();
$modeloPregunta = new Pregunta();
$modeloOpcion = new Opcion();

// Traemos los datos de la prueba
$database = new Conexion();
$db = $database->getConexion();
$stmt = $db->prepare("SELECT * FROM pruebas WHERE id_prueba = ?");
$stmt->execute([$id_prueba]);
$prueba = $stmt->fetch(PDO::FETCH_OBJ);

// Si la consulta devolvió false (la prueba no existe en la BD), detenemos todo
if (!$prueba) {
    echo "<div style='text-align:center; padding: 50px; font-family: sans-serif;'><h2>Prueba no encontrada</h2><p>La evaluación a la que intentas acceder no existe o fue eliminada.</p></div>";
    exit;
}

$preguntas = $modeloPregunta->obtenerPorPrueba($id_prueba);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title><?= $prueba->nombre ?> - Evaluación</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .timer-sticky {
            position: sticky;
            top: 0;
            background: white;
            padding: 15px;
            border-bottom: 2px solid var(--primary-color);
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pregunta-bloque {
            margin-bottom: 40px;
        }

        .opcion-item {
            display: block;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            margin-top: 8px;
            cursor: pointer;
            transition: 0.2s;
        }

        .opcion-item:hover {
            background: #f3f4f6;
        }

        input[type="radio"],
        input[type="checkbox"] {
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <div class="timer-sticky">
        <div><strong>Candidato:</strong> <?= $_SESSION['nombre_candidato'] ?></div>
        <div id="timer" style="font-size: 1.2rem; font-weight: 600; color: #dc2626;">
            Tiempo restante: --:--
        </div>
    </div>

    <div class="container" style="margin-top: 30px;">
        <header style="margin-bottom: 40px;">
            <h1><?= $prueba->nombre ?></h1>
            <p class="text-muted">Por favor, responde con honestidad todas las preguntas.</p>
        </header>

        <form id="form-examen" action="../controllers/procesar_examen.php" method="POST">
            <input type="hidden" name="id_prueba" value="<?= $id_prueba ?>">

            <?php foreach ($preguntas as $index => $pre): ?>
                <div class="pregunta-bloque card">
                    <p style="font-weight: 600; font-size: 1.1rem; margin-bottom: 15px;">
                        <?= ($index + 1) ?>. <?= htmlspecialchars($pre->enunciado) ?>
                    </p>

                    <?php if (!empty($pre->imagen_url)): ?>
                        <div style="margin-bottom: 20px; text-align: center;">
                            <img src="<?= htmlspecialchars($pre->imagen_url) ?>" alt="Imagen de apoyo"
                                style="max-width: 100%; border-radius: 8px; border: 1px solid var(--border-color);">
                        </div>
                    <?php endif; ?>

                    <?php
                    $opciones = $modeloOpcion->obtenerPorPregunta($pre->id_pregunta);
                    if ($pre->tipo_input == 'text'): ?>
                        <textarea name="respuesta_<?= $pre->id_pregunta ?>" class="form-control" rows="3"
                            placeholder="Escribe tu respuesta aquí..."></textarea>
                    <?php else: ?>
                        <?php foreach ($opciones as $opc): ?>
                            <label class="opcion-item">
                                <input type="<?= $pre->tipo_input ?>"
                                    name="pregunta_<?= $pre->id_pregunta ?><?= ($pre->tipo_input == 'checkbox') ? '[]' : '' ?>"
                                    value="<?= $opc->id_opcion ?>">
                                <?= htmlspecialchars($opc->texto_opcion) ?>
                            </label>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div style="margin-bottom: 100px;">
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px;">Finalizar y Enviar
                    Prueba</button>
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const display = document.getElementById('timer');
            const formExamen = document.getElementById('form-examen');

            // Obtenemos el tiempo inicial desde PHP
            const tiempoInicialMinutos = <?= $prueba->tiempo_limite_minutos ?>;
            const idPrueba = <?= $id_prueba ?>;

            // Creamos una clave única en el navegador para esta prueba en específico
            const storageKey = `examen_${idPrueba}_tiempo_restante`;

            // Revisamos si ya había un tiempo guardado (por si el usuario recargó la página)
            let tiempoRestante = localStorage.getItem(storageKey);

            if (!tiempoRestante) {
                // Si no hay tiempo guardado, es la primera vez que entra: calculamos los segundos totales
                tiempoRestante = tiempoInicialMinutos * 60;
            } else {
                // Si ya había tiempo, lo convertimos a número
                tiempoRestante = parseInt(tiempoRestante);
            }

            // Función para renderizar el tiempo en pantalla
            const actualizarPantalla = (segundos) => {
                const mins = Math.floor(segundos / 60);
                const secs = segundos % 60;

                display.textContent = `Tiempo restante: ${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;

                // Detalles SaaS: Cambiamos el color a rojo cuando queden menos de 3 minutos (180 segundos)
                if (segundos <= 180) {
                    display.style.color = '#dc2626'; // Rojo alerta
                } else {
                    display.style.color = '#374151'; // Gris oscuro normal
                }
            };

            // Renderizamos el tiempo inicial inmediatamente para que no haya parpadeos
            actualizarPantalla(tiempoRestante);

            // Arrancamos el intervalo
            const countdown = setInterval(() => {
                tiempoRestante--;

                // Guardamos el progreso segundo a segundo en el navegador
                localStorage.setItem(storageKey, tiempoRestante);

                actualizarPantalla(tiempoRestante);

                // Si el tiempo llega a cero
                if (tiempoRestante <= 0) {
                    clearInterval(countdown);
                    localStorage.removeItem(storageKey); // Limpiamos el rastro
                    alert("⏳ Se ha agotado el tiempo. Tu examen se enviará automáticamente con las respuestas que hayas alcanzado a contestar.");
                    formExamen.submit();
                }
            }, 1000);

            // Si el usuario termina antes y envía el formulario manualmente, también limpiamos el storage
            formExamen.addEventListener('submit', () => {
                localStorage.removeItem(storageKey);
            });
        });
    </script>
</body>

</html>