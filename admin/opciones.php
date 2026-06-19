<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Opciones</title>
    <link rel="stylesheet" href="../public/css/style.css">
    
</head>
<body>
    <div class="container">
        <a href="preguntas.php" style="display: inline-block; margin-bottom: 20px; color: var(--text-muted); text-decoration: none;">&larr; Volver a Preguntas</a>
        
        <h1 style="margin-bottom: 24px; font-weight: 600;">Opciones de Respuesta</h1>

        <div class="card">
            <div class="card-header">Agregar Nueva Opción</div>
            <form id="form-opcion">
                <input type="hidden" name="id_pregunta" value="1">

                <div class="form-group">
                    <label for="texto_opcion">Texto de la Opción</label>
                    <input type="text" id="texto_opcion" name="texto_opcion" class="form-control" placeholder="Ej. París" required>
                </div>
                
                <div class="form-group" style="display: flex; gap: 16px;">
                    <div style="flex: 1;">
                        <label for="es_correcta">¿Es la respuesta correcta?</label>
                        <select id="es_correcta" name="es_correcta" class="form-control">
                            <option value="0">No</option>
                            <option value="1">Sí</option>
                        </select>
                    </div>
                    
                    <div style="flex: 1;">
                        <label for="valor_puntos">Puntos por esta opción</label>
                        <input type="number" id="valor_puntos" name="valor_puntos" class="form-control" value="0" required>
                    </div>
                </div>

                <div style="margin-top: 24px; text-align: right;">
                    <button type="submit" class="btn btn-primary">Agregar Opción</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../public/js/app.js"></script>
</body>
</html>