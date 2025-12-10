<!-- includes/tarjeta_salon.php -->
<?php
// Recibe $salon como variable
$posibles = ['jpg', 'png', 'webp'];
$urlFoto = 'img/salon' . $salon['id_salon'] . '.jpg'; // fallback
foreach ($posibles as $ext) {
    if (file_exists(__DIR__ . '/../img/salon' . $salon['id_salon'] . '.' . $ext)) {
        $urlFoto = 'img/salon' . $salon['id_salon'] . '.' . $ext;
        break;
    }
}

// Calificación
$stmtCalif = $pdo->prepare("SELECT AVG(estrellas) as promedio, COUNT(*) as total FROM calificacion WHERE id_salon = ?");
$stmtCalif->execute([$salon['id_salon']]);
$califInfo = $stmtCalif->fetch(PDO::FETCH_ASSOC);
$promedio = $califInfo['promedio'] ? round($califInfo['promedio'], 1) : 0;
$totalReseñas = $califInfo['total'];

$estrellasHTML = '';
for ($i = 1; $i <= 5; $i++) {
    if ($i <= $promedio) $estrellasHTML .= '<i class="fas fa-star"></i>';
    elseif ($i - 0.5 <= $promedio) $estrellasHTML .= '<i class="fas fa-star-half-alt"></i>';
    else $estrellasHTML .= '<i class="far fa-star"></i>';
}
?>

<div class="salon-card">
    <img src="<?= htmlspecialchars($urlFoto); ?>" 
         alt="<?= htmlspecialchars($salon['nombre']); ?>" 
         onerror="this.src='https://placehold.co/280x180/25d1b2/0c443a?text=<?= urlencode($salon['nombre']); ?>'">
    <h3><?= htmlspecialchars($salon['nombre']); ?></h3>
    <p>📞 <?= htmlspecialchars($salon['telefono']); ?></p>
    <p>DESCRIPCION:</p>
    <p><?= htmlspecialchars($salon['descripcion']); ?></p>
    <p>📍 <?= htmlspecialchars(substr($salon['direccion'],0,30)) . (strlen($salon['direccion'])>30?'...':''); ?></p>
    <div class="rating">
        <div class="promedio-estrellas"><?= $estrellasHTML; ?></div>
        <div class="promedio-calificacion"><?= $promedio; ?>/5 (<?= $totalReseñas; ?> reseñas)</div>
    </div>
    <a href="https://www.google.com/maps?q=<?= $salon['latitud']; ?>,<?= $salon['longitud']; ?>" target="_blank" class="btn-ubicacion">Ubicación</a>
    <button class="btn-resenas" onclick="mostrarResenas(<?= $salon['id_salon']; ?>)">Ver reseñas</button>
    <button class="btn-mas-info" onclick="mostrarInfoSalon(<?= $salon['id_salon']; ?>)">Más Información</button>
</div>