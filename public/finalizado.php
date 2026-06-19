<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluación Finalizada</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: var(--bg-body);
        }
        .success-card {
            max-width: 450px;
            text-align: center;
            padding: 40px 30px;
        }
        .check-icon {
            width: 64px;
            height: 64px;
            background-color: #d1fae5;
            color: #059669;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 20px auto;
        }
    </style>
</head>
<body>

    <div class="card success-card">
        <div class="check-icon">✓</div>
        <h1 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 12px;">Evaluación Guardada</h1>
        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 30px;">
            Tus respuestas han sido registradas exitosamente en nuestra base de datos. Ya puedes cerrar esta ventana con seguridad.
        </p>
        
        <a href="index.php" class="btn btn-primary" style="text-decoration: none; display: inline-block;">Volver al Inicio</a>
    </div>

</body>
</html>