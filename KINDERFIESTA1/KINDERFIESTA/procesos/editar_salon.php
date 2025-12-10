<?php
header('Content-Type: application/json; charset=utf8');
if (session_status() == PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['rol'] !== 'administrador') {
    echo json_encode(['success' => false, 'message' => 'Acceso denegado.']);
    exit;
}
require_once __DIR__ . '/../conexion.php';

try {
    $id = $_POST['id_salon'] ?? null;
    if (!$id) throw new Exception('ID no proporcionado.');

    $nombre = trim($_POST['nombre'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $latitud = filter_var($_POST['latitud'] ?? '', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $longitud = filter_var($_POST['longitud'] ?? '', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

    if (empty($nombre) || empty($telefono) || empty($direccion) || empty($descripcion) || empty($latitud) || empty($longitud)) {
        throw new Exception('Todos los campos son obligatorios.');
    }

    $db = new conexion();
    $pdo = $db->getConnection();

    // Actualizar datos del salón
    $stmt = $pdo->prepare("UPDATE salon SET nombre=?, telefono=?, direccion=?, descripcion=?, latitud=?, longitud=? WHERE id_salon=?");
    $exito = $stmt->execute([$nombre, $telefono, $direccion, $descripcion, $latitud, $longitud, $id]);

    // Si se subió una nueva imagen, reemplazarla
    if (isset($_FILES['imagen_salon']) && $_FILES['imagen_salon']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['imagen_salon']['tmp_name'];
        $file_ext = strtolower(pathinfo($_FILES['imagen_salon']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($file_ext, $allowed)) {
            throw new Exception('Formato de imagen no permitido.');
        }
        if ($file_ext === 'jpeg') $file_ext = 'jpg';

        $nuevo_nombre = "salon" . $id . "." . $file_ext;
        $ruta_destino = __DIR__ . "/../img/" . $nuevo_nombre;

        if (!move_uploaded_file($file_tmp, $ruta_destino)) {
            throw new Exception('Error al guardar la imagen.');
        }
    }

    if ($exito) {
        echo json_encode(['success' => true, 'message' => 'Salón actualizado con éxito.']);
    } else {
        throw new Exception('Error al actualizar.');
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>