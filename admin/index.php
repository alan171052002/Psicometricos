<?php
// Incluimos el modelo para traer los datos antes de renderizar el HTML
require_once '../models/Prueba.php';
$modeloPrueba = new Prueba();
$lista_pruebas = $modeloPrueba->obtenerResumen();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pruebas Psicométricas</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h1 style="font-weight: 600;">Gestión de Pruebas</h1>
            </div>

        <div class="card">
            <div class="card-header">Crear Nueva Prueba</div>
            <form id="form-prueba">
                <div class="form-group">
                    <label for="nombre">Nombre de la prueba</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Ej. Test de Lógica Matemática" required>
                </div>
                
                <div class="form-group" style="display: flex; gap: 16px;">
                    <div style="flex: 1;">
                        <label for="tiempo_limite">Tiempo límite (Minutos)</label>
                        <input type="number" id="tiempo_limite" name="tiempo_limite" class="form-control" placeholder="Ej. 30" required>
                    </div>
                    
                    <div style="flex: 1;">
                        <label for="es_evaluable">Tipo de Evaluación</label>
                        <select id="es_evaluable" name="es_evaluable" class="form-control">
                            <option value="1">Con Puntuación</option>
                            <option value="0">Perfil / Personalidad</option>
                        </select>
                    </div>
                </div>

                <div style="margin-top: 16px; text-align: right;">
                    <button type="submit" class="btn btn-primary">Guardar Prueba</button>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="card-header">Pruebas Registradas</div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Preguntas</th>
                            <th>Tiempo</th>
                            <th>Tipo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($lista_pruebas) > 0): ?>
                            <?php foreach ($lista_pruebas as $prueba): ?>
                                <tr>
                                    <td style="color: var(--text-muted);">#<?= $prueba->id_prueba ?></td>
                                    <td style="font-weight: 500;"><?= htmlspecialchars($prueba->nombre) ?></td>
                                    <td><?= $prueba->total_preguntas ?></td>
                                    <td><?= $prueba->tiempo_limite_minutos ?> min</td>
                                    <td>
                                        <?php if ($prueba->es_evaluable): ?>
                                            <span class="badge badge-blue">Evaluada</span>
                                        <?php else: ?>
                                            <span class="badge badge-gray">Personalidad</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="preguntas.php?id_prueba=<?= $prueba->id_prueba ?>" style="color: var(--primary-color); text-decoration: none; font-weight: 500; font-size: 0.875rem;">Editar / Preguntas &rarr;</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 32px 0;">
                                    No hay pruebas registradas aún.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="../public/js/app.js"></script>
    <script>
        // Pequeño hack para recargar la página y ver la nueva prueba en la tabla al guardar
        document.getElementById('form-prueba').addEventListener('submit', () => {
            setTimeout(() => { location.reload(); }, 500); 
        });
    </script>
</body>
</html>