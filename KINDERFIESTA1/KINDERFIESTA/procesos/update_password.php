<?php
// procesos/update_password.php
require_once __DIR__ . '/../conexion.php';

// Verificar si el usuario está autenticado
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['rol'] !== 'administrador') {
    echo "Acceso no autorizado.";
    exit;
}

// Obtener la nueva contraseña
$usuario = $_SESSION['usuario']; // Obtienes el usuario desde la sesión del admin
$clave = $_POST['clave'] ?? ''; // La nueva contraseña

// Validar que la contraseña no esté vacía
if (empty($clave)) {
    echo "La contraseña es requerida.";
    exit;
}

// Hashear la contraseña antes de guardarla
$claveHash = password_hash($clave, PASSWORD_DEFAULT);

// Conectar a la base de datos
$pdo = (new conexion())->getConnection();

try {
    // Usar una consulta preparada para actualizar la contraseña
    $stmt = $pdo->prepare("UPDATE administrador SET clave = ? WHERE usuario = ?");
    $stmt->execute([$claveHash, $usuario]);

    echo "Contraseña actualizada exitosamente.";
} catch(PDOException $e) {
    // Manejo de errores
    echo "Error al actualizar la contraseña: " . $e->getMessage();
}
?>
