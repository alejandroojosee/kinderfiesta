<?php
// procesos/toggle_estado_salon.php
header('Content-Type: application/json; charset=utf8');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar acceso de administrador
if (!isset($_SESSION['loggedin']) || $_SESSION['rol'] !== 'administrador') {
    echo json_encode(['success' => false, 'message' => 'Acceso denegado.']);
    exit;
}

require_once __DIR__ . '/../conexion.php';

try {
    // Validar y obtener el ID
    $id = filter_var($_POST['id_salon'] ?? null, FILTER_VALIDATE_INT);
    if (!$id || $id <= 0) {
        throw new Exception('ID de salón inválido.');
    }

    $database = new conexion();
    $pdo = $database->getConnection();

    // Alternar estado: 1 → 0, 0 → 1
    $stmt = $pdo->prepare("UPDATE salon SET estado = 1 - estado WHERE id_salon = ?");
    $exito = $stmt->execute([$id]);

    if ($exito) {
        echo json_encode(['success' => true, 'message' => 'Estado actualizado correctamente.']);
    } else {
        throw new Exception('No se pudo actualizar el estado.');
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>