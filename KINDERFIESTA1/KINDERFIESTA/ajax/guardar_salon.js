// jax/guardar_salon.js

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formNuevoSalon');
    
    if (!form) return; // Si no existe el formulario, no hacemos nada

    form.addEventListener('submit', function (e) {
        e.preventDefault(); // ¡Evitamos que se recargue la página!

        // Creamos un objeto FormData con todos los campos del formulario
        const formData = new FormData(form);

        // Enviamos los datos con fetch (AJAX moderno)
        fetch('procesos/guardar_salon.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            // Verificamos que la respuesta sea JSON válido
            if (!response.ok) throw new Error('Error en la red');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // ✅ Éxito
                alert('✅ ' + data.message);

                // Opcional: limpiar el formulario
                form.reset();

                // Opcional: recargar la lista de salones (si la tienes en otra parte)
                // location.reload(); // ⚠️ Solo si no puedes actualizar dinámicamente

                // O mejor: agregar la tarjeta sin recargar (ver PASO 4)
            } else {
                // ❌ Error
                alert('❌ Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('⚠️ Ocurrió un error al conectar con el servidor.');
        });
    });
});