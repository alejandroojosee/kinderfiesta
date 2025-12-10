<?php
// admin.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar si el usuario ha iniciado sesión y es administrador
if (!isset($_SESSION['loggedin']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/conexion.php'; 
$database = new conexion();
$pdo = $database->getConnection();
include 'includes/headerAdmin.php';
?>

<section class="admin-panel">
    <h1 class="titulo-admin"><span style="color:red;">Panel de </span> Administración</h1>
    <p style="font-size: 15px;">Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?>. Aquí puedes gestionar los salones.</p>

    <!-- ✅ FORMULARIO DE REGISTRO -->
    <div class="form-registro-salon">
        <center><h1>Registrar Nuevo Salón</h1></center>
        <form id="formNuevoSalon" onsubmit="registrarSalon(event)" enctype="multipart/form-data">
            <div class="form-resena">
                <input type="text" name="nombre" placeholder="Nombre del Salón" required>
                <input type="tel" name="telefono" placeholder="Teléfono" required>
                <input type="text" name="direccion" placeholder="Dirección" required>
                <textarea name="descripcion" placeholder="Descripción breve..." required></textarea>
                <input type="text" name="latitud" placeholder="Latitud (ej: -16.531234)" required>
                <input type="text" name="longitud" placeholder="Longitud (ej: -68.151234)" required>
                
                <label for="imagen_salon" style="display: block; margin-top: 10px; margin-bottom: 5px; font-weight: bold;">
                    Seleccionar Imagen del Salón (Máx. 2MB, JPG/PNG):
                </label>
                <input type="file" id="imagen_salon" name="imagen_salon" accept="image/jpeg, image/png" required style="padding: 10px; border: 1px solid #ccc; width: 100%; box-sizing: border-box;">
                <button type="submit">Guardar Salón</button>
            </div>
        </form>
        <p id="registroSalonMessage" class="mensaje"></p>
    </div> <!-- 👈 CIERRA AQUÍ el div del formulario -->

    <!-- ✅ LISTA DE SALONES (FUERA DEL FORMULARIO) -->
    <?php
    $stmt = $pdo->query("SELECT * FROM salon ORDER BY id_salon DESC");
    $salones = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <h2>Salones registrados</h2>
    <div id="listaSalonesAdmin"> <!-- Usa ID para actualizar con JS -->
        <?php foreach ($salones as $s): ?>
            <div class="salon-item-admin" style="border:1px solid #ddd; padding:15px; margin:15px 0; border-radius:10px; background:#f9f9f9;">
                <strong><?= htmlspecialchars($s['nombre']) ?></strong> 
                <?php if (isset($s['estado'])): ?>
                    <span style="color:<?= $s['estado'] ? 'green' : 'red'; ?>; font-weight:bold;">
                        (<?= $s['estado'] ? 'Activo' : 'Inactivo'; ?>)
                    </span>
                <?php endif; ?>
                <br>
                📞 <?= htmlspecialchars($s['telefono']) ?><br>
                📍 <?= htmlspecialchars($s['direccion']) ?><br>
                
                <!-- Botones -->
                <button onclick="editarSalon(<?= $s['id_salon']; ?>)" style="margin:5px; padding:5px 10px; background:#0c443a; color:white; border:none; border-radius:4px;">
                    Editar
                </button>
                <?php if (isset($s['estado'])): ?>
                    <button onclick="toggleEstado(<?= $s['id_salon']; ?>, <?= (int)$s['estado']; ?>)" 
                            style="margin:5px; padding:5px 10px; background:<?= $s['estado'] ? '#d32f2f' : '#388e3c'; ?>; color:white; border:none; border-radius:4px;">
                        <?= $s['estado'] ? 'Desactivar' : 'Activar'; ?>
                    </button>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Modal de Edición de Salón -->
<div id="modalEditarSalon" class="modal" style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.6);">
    <div style="background:white; margin:5% auto; padding:20px; border-radius:15px; width:90%; max-width:600px;">
        <span onclick="cerrarModalEditar()" style="float:right; font-size:24px; cursor:pointer;">&times;</span>
        <h2 style="margin-top:0; color:#0c443a;">Editar Salón</h2>
        <form id="formEditarSalon" enctype="multipart/form-data">
            <input type="hidden" id="edit_id_salon" name="id_salon">
            
            <label>Nombre:</label>
            <input type="text" id="edit_nombre" name="nombre" required style="width:100%; padding:8px; margin:5px 0;">

            <label>Teléfono:</label>
            <input type="tel" id="edit_telefono" name="telefono" required style="width:100%; padding:8px; margin:5px 0;">

            <label>Dirección:</label>
            <input type="text" id="edit_direccion" name="direccion" required style="width:100%; padding:8px; margin:5px 0;">

            <label>Descripción:</label>
            <textarea id="edit_descripcion" name="descripcion" required style="width:100%; padding:8px; margin:5px 0; height:80px;"></textarea>

            <label>Latitud:</label>
            <input type="text" id="edit_latitud" name="latitud" required style="width:100%; padding:8px; margin:5px 0;">

            <label>Longitud:</label>
            <input type="text" id="edit_longitud" name="longitud" required style="width:100%; padding:8px; margin:5px 0;">

            <label>Imagen (opcional - reemplaza la actual):</label>
            <input type="file" id="edit_imagen" name="imagen_salon" accept="image/*" style="width:100%; margin:10px 0;">

            <button type="submit" style="background:#0c443a; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; margin-top:10px;">
                Guardar Cambios
            </button>
        </form>
        <p id="mensajeEditar" style="margin-top:10px;"></p>
    </div>
</div>
</section>

<script>
// ... tu función registrarSalon() ...
/**
 * Función AJAX para registrar un nuevo salón, incluyendo la imagen.
 */
function registrarSalon(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    const messageElement = document.getElementById('registroSalonMessage');
    
    // Validación del archivo
    const imagenInput = document.getElementById('imagen_salon');
    if (imagenInput.files.length === 0) {
        messageElement.className = 'mensaje mensaje-error';
        messageElement.textContent = 'Debe seleccionar una imagen para el salón.';
        return;
    }

    const file = imagenInput.files[0];
    const MAX_SIZE = 2097152; // 2MB
    if (file.size > MAX_SIZE) {
        messageElement.className = 'mensaje mensaje-error';
        messageElement.textContent = 'El archivo es demasiado grande. Máximo 2MB.';
        return;
    }

    messageElement.className = 'mensaje mensaje-info';
    messageElement.textContent = 'Guardando salón...';

    fetch('procesos/guardar_salon.php', {
        method: 'POST',
        body: formData
    })
    .then(resp => {
        const contentType = resp.headers.get("content-type");
        if (contentType && contentType.includes("application/json")) {
            return resp.json();
        } else {
            throw new Error('Respuesta no válida del servidor.');
        }
    })
    .then(data => {
        if (data.success) {
            messageElement.className = 'mensaje mensaje-exito';
            messageElement.textContent = data.message;
            form.reset();
        } else {
            messageElement.className = 'mensaje mensaje-error';
            messageElement.textContent = data.message || 'Error al registrar el salón.';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        messageElement.className = 'mensaje mensaje-error';
        messageElement.textContent = 'Error de conexión al servidor.';
    });
}
// ✅ Agrega también las funciones de edición y estado
function editarSalon(id) {
    // Mostrar el modal
    document.getElementById('modalEditarSalon').style.display = 'block';

    // Cargar los datos del salón vía AJAX
    fetch('procesos/obtener_salon.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const s = data.salon;
                document.getElementById('edit_id_salon').value = s.id_salon;
                document.getElementById('edit_nombre').value = s.nombre;
                document.getElementById('edit_telefono').value = s.telefono;
                document.getElementById('edit_direccion').value = s.direccion;
                document.getElementById('edit_descripcion').value = s.descripcion;
                document.getElementById('edit_latitud').value = s.latitud;
                document.getElementById('edit_longitud').value = s.longitud;
            } else {
                alert('Error al cargar los datos del salón.');
                cerrarModalEditar();
            }
        })
        .catch(e => {
            console.error(e);
            alert('Error de conexión');
            cerrarModalEditar();
        });
}

function cerrarModalEditar() {
    document.getElementById('modalEditarSalon').style.display = 'none';
}
function toggleEstado(id, estadoActual) {
    if (!confirm(`¿${estadoActual ? 'Desactivar' : 'Activar'} este salón?`)) return;

    fetch('procesos/toggle_estado_salon.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_salon=' + id
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            // Recargar la lista
            location.reload(); // O usa AJAX si ya tienes el endpoint
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(e => {
        alert('Error de conexión');
    });
}
// Manejar el envío del formulario de edición
document.getElementById('formEditarSalon').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const msg = document.getElementById('mensajeEditar');
    msg.textContent = 'Guardando...';
    msg.style.color = 'black';

    fetch('procesos/editar_salon.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            msg.style.color = 'green';
            msg.textContent = data.message;
            // Recargar la página después de 1 segundo
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            msg.style.color = 'red';
            msg.textContent = data.message;
        }
    })
    .catch(e => {
        msg.style.color = 'red';
        msg.textContent = 'Error de conexión.';
        console.error(e);
    });
});
</script>


<?php include 'includes/footer.php'; ?>