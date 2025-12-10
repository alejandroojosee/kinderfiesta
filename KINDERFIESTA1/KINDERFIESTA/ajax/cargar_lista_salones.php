<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['rol'] !== 'administrador') {
    http_response_code(403);
    exit('Acceso denegado');
}

require_once __DIR__ . '/../conexion.php';
$database = new conexion();
$pdo = $database->getConnection();

$stmt = $pdo->query("SELECT * FROM salon ORDER BY id_salon DESC");
$salones = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php foreach ($salones as $s): ?>
    <div class="salon-item-admin" style="border:1px solid #ddd; padding:15px; margin:15px 0; border-radius:10px; background:#f9f9f9;">
        <strong><?= htmlspecialchars($s['nombre']) ?></strong> 
        <span style="color:<?= $s['estado'] ? 'green' : 'red'; ?>; font-weight:bold;">
            (<?= $s['estado'] ? 'Activo' : 'Inactivo'; ?>)
        </span>
        <br>
        📞 <?= htmlspecialchars($s['telefono']) ?><br>
        📍 <?= htmlspecialchars($s['direccion']) ?><br>
        
        <button onclick="editarSalon(<?= $s['id_salon']; ?>)" style="margin:5px; padding:5px 10px; background:#0c443a; color:white; border:none; border-radius:4px;">
            Editar
        </button>
        <button onclick="toggleEstado(<?= $s['id_salon']; ?>, <?= (int)$s['estado']; ?>)" 
                style="margin:5px; padding:5px 10px; background:<?= $s['estado'] ? '#d32f2f' : '#388e3c'; ?>; color:white; border:none; border-radius:4px;">
            <?= $s['estado'] ? 'Desactivar' : 'Activar'; ?>
        </button>
    </div>
<?php endforeach; ?>