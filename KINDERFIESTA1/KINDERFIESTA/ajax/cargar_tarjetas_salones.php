<?php
require_once __DIR__ . '/../conexion.php';
session_start(); // por si necesitas algo después

$database = new conexion();
$pdo = $database->getConnection();

$stmt = $pdo->query("SELECT * FROM salon ORDER BY id_salon DESC");
$salones = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($salones as $salon) {
    include __DIR__ . '/../includes/tarjeta_salon.php';
}
?>