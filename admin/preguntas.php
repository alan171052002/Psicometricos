<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Preguntas</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>

<body>
    <div class="container">
        <a href="index.php"
            style="display: inline-block; margin-bottom: 20px; color: var(--text-muted); text-decoration: none;">&larr;
            Volver a Pruebas</a>

        <h1 style="margin-bottom: 24px; font-weight: 600;">Agregar Preguntas a la Prueba</h1>

        <div class="card">
            <div class="card-header">Nueva Pregunta</div>
            <form id="form-pregunta">
                <?php
                // Capturamos el ID de la prueba desde la URL, si no viene, no podemos continuar
                $id_prueba_actual = $_GET['id_prueba'] ?? null;

                if (!$id_prueba_actual) {
                    echo "<div style='color: red; padding: 20px;'>Error: No has seleccionado a qué prueba vas a agregarle preguntas. Regresa al panel principal.</div>";
                    exit;
                }
                ?>
                <input type="hidden" name="id_prueba" value="<?= htmlspecialchars($id_prueba_actual) ?>">

                <div class="form-group">
                    <label for="enunciado">Enunciado de la pregunta</label>
                    <textarea id="enunciado" name="enunciado" class="form-control" rows="3"
                        placeholder="Ej. ¿Cuál es la capital de Francia?" required></textarea>
                </div>
                <div class="form-group">
                    <label for="imagen">Imagen de apoyo (Opcional)</label>
                    <input type="file" id="imagen" name="imagen" class="form-control"
                        accept="image/jpeg, image/png, image/webp">
                </div>

                <div class="form-group" style="display: flex; gap: 16px;">
                    <div style="flex: 2;">
                        <label for="tipo_input">Tipo de Respuesta</label>
                        <select id="tipo_input" name="tipo_input" class="form-control" required>
                            <option value="radio">Opción Múltiple (Una sola respuesta - Radio)</option>
                            <option value="checkbox">Casillas (Múltiples respuestas - Checkbox)</option>
                            <option value="text">Texto Abierto</option>
                        </select>
                    </div>

                    <div style="flex: 1;">
                        <label for="orden">Orden de aparición</label>
                        <input type="number" id="orden" name="orden" class="form-control" value="1" required>
                    </div>
                </div>

                <div style="margin-top: 24px; text-align: right;">
                    <button type="submit" class="btn btn-primary">Agregar Pregunta</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../public/js/app.js"></script>
</body>

</html>