<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Evaluaciones</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Estilos adicionales para centrar el login en toda la pantalla */
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: var(--bg-body);
        }
        .login-container {
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="card">
            <div style="text-align: center; margin-bottom: 24px;">
                <h1 style="font-size: 1.5rem; font-weight: 600;">Evaluación Psicométrica</h1>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-top: 8px;">Ingresa tus datos para comenzar la prueba</p>
            </div>

            <form id="form-registro-candidato">
                <div class="form-group">
                    <label for="nombre_completo">Nombre Completo</label>
                    <input type="text" id="nombre_completo" name="nombre_completo" class="form-control" placeholder="Ej. Juan Pérez" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="juan@ejemplo.com" required>
                </div>

                <div style="margin-top: 24px;">
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Comenzar Prueba</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('form-registro-candidato').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const btnSubmit = this.querySelector('button');
            btnSubmit.textContent = 'Procesando...';
            btnSubmit.disabled = true;

            // Fíjate que subimos un nivel para entrar a controllers
            fetch('../controllers/candidato_controller.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Si se registra bien, lo mandamos a la vista de la prueba (que haremos a continuación)
                    // Le pasamos el ID de la prueba por URL. Asumamos que hará la prueba ID 1 por ahora.
                    window.location.href = 'evaluacion.php?id_prueba=2';
                } else {
                    alert('❌ Error: ' + data.message);
                    btnSubmit.textContent = 'Comenzar Prueba';
                    btnSubmit.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Ocurrió un error de conexión.');
                btnSubmit.textContent = 'Comenzar Prueba';
                btnSubmit.disabled = false;
            });
        });
    </script>
</body>
</html>