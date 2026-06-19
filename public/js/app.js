document.addEventListener('DOMContentLoaded', () => {

    // Buscamos el formulario por su ID
    const formPrueba = document.getElementById('form-prueba');

    if (formPrueba) {
        formPrueba.addEventListener('submit', function (e) {
            e.preventDefault(); // Evitamos que la página se recargue

            // Recolectamos automáticamente todos los datos de los inputs
            const formData = new FormData(this);

            // Configuramos la petición Fetch
            fetch('../controllers/prueba_controller.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json()) // Convertimos la respuesta de PHP a JSON
                .then(data => {
                    if (data.success) {
                        // Si todo salió bien
                        alert('✅ ' + data.message);
                        formPrueba.reset(); // Limpiamos el formulario para crear otra prueba

                        // Más adelante, aquí podríamos actualizar la tabla visualmente
                    } else {
                        // Si PHP nos mandó un error de validación
                        alert('❌ Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error en la petición Fetch:', error);
                    alert('❌ Ocurrió un error de conexión con el servidor.');
                });
        });
    }
    // Lógica para el formulario de Preguntas
    const formPregunta = document.getElementById('form-pregunta');

    if (formPregunta) {
        formPregunta.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('../controllers/pregunta_controller.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ ' + data.message);

                        // Solo limpiamos el enunciado para que sea fácil agregar la siguiente
                        document.getElementById('enunciado').value = '';

                        // Incrementamos el orden automáticamente para facilitar la captura
                        let inputOrden = document.getElementById('orden');
                        inputOrden.value = parseInt(inputOrden.value) + 1;
                    } else {
                        alert('❌ Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ Ocurrió un error al guardar la pregunta.');
                });
        });
    }
    // Lógica para el formulario de Opciones de Respuesta
    const formOpcion = document.getElementById('form-opcion');

    if (formOpcion) {
        formOpcion.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('../controllers/opcion_controller.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Notificación discreta o alert
                        alert('✅ ' + data.message);

                        // Limpiamos el texto para capturar la siguiente opción rápido
                        document.getElementById('texto_opcion').value = '';

                        // Por comodidad, reseteamos el select a "No" y los puntos a "0"
                        document.getElementById('es_correcta').value = '0';
                        document.getElementById('valor_puntos').value = '0';

                        // Devolvemos el foco al input de texto para no tener que usar el mouse
                        document.getElementById('texto_opcion').focus();
                    } else {
                        alert('❌ Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ Ocurrió un error al guardar la opción.');
                });
        });
    }
});