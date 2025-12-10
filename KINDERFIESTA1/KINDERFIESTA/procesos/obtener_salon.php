<?php
header('Content-Type: application/json; charset=utf8');
if (session_status() == PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['rol'] !== 'administrador') {
    echo json_encode(['success' => false, 'message' => 'Acceso denegado.']);
    exit;
}
require_once __DIR__ . '/../conexion.php';

try {
    $id = $_GET['id'] ?? null;
    if (!$id || !is_numeric($id)) {
        throw new Exception('ID inválido.');
    }

    $db = new conexion();
    $pdo = $db->getConnection();
    $stmt = $pdo->prepare("SELECT * FROM salon WHERE id_salon = ?");
    $stmt->execute([$id]);
    $salon = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($salon) {
        echo json_encode(['success' => true, 'salon' => $salon]);
    } else {
        throw new Exception('Salón no encontrado.');
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>