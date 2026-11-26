<?php
require_once 'includes/config.php';
include 'includes/datos.php';
include 'includes/funciones.php';
include 'includes/header.php';

// Recoger datos de la URL (GET)
$nombre = $_GET['nombre'] ?? 'Agente anónimo';
$dificultad = $_GET['dificultad'] ?? 'Fácil';
$protagonista = $_GET['protagonista'] ?? '';
$comentario = trim($_GET['comentario'] ?? '');

// Filtrar misiones según la dificultad seleccionada
$misionesFiltradas = filtrarPorDificultad($misiones, $dificultad);

// He añadido esto: Ordenar por recompensa de mayor a menor
$misionesFiltradas = ordenarPorRecompensa($misionesFiltradas);

// Calcular recompensa total
$totalRecompensa = calcularRecompensaTotal($misionesFiltradas);

// He añadido esto: Misión con mayor recompensa
$misionMasCara = obtenerMisionMasCara($misionesFiltradas);
?>

<h2>📋 Resultados de la operación</h2>

<p><?php echo saludarAgente($nombre); ?></p>
<p><strong>Dificultad seleccionada:</strong> <?php echo htmlspecialchars($dificultad); ?></p>
<p><strong>Protagonista asignado:</strong> <?php echo htmlspecialchars($personajes[$protagonista] ?? $protagonista); ?></p>
<?php if ($comentario !== ''): ?>
    <div class="card">
        <strong>💬 Comentario:</strong><br>
        <?php echo nl2br(htmlspecialchars($comentario)); ?>
    </div>
<?php endif; ?>

<hr>

<h3>🎯 Misiones asignadas (<?php echo count($misionesFiltradas); ?>)</h3>

<?php if (count($misionesFiltradas) > 0): ?>
    <?php foreach ($misionesFiltradas as $mision): ?>
        
        <div class="card">
            <h4><?php echo htmlspecialchars($mision['nombre']); ?></h4>
            <p><?php echo htmlspecialchars($mision['descripcion']); ?></p>

            <!--He cambio el paso 8 por esto, despues de poner el codigo nuevo en funciones.php: -->
            <p>Dificultad: <?php echo generarEstrellas($mision['dificultad']); ?></p>

            
            <p>
                <span class="badge"><?php echo htmlspecialchars($mision['dificultad']); ?></span>
                <strong>Recompensa:</strong> <?php echo MONEDA . ' ' . number_format($mision['recompensa'], 0, ',', '.'); ?>
            </p>
            <p><strong>Protagonista original:</strong> <?php echo htmlspecialchars($mision['protagonista']); ?></p>
        </div> 
        
    <?php endforeach; ?>
<?php else: ?>
    <div class="card">
        <p>No hay misiones disponibles con esa dificultad. ¡Prueba con otra!</p>
    </div>
<?php endif; ?>

<hr>

<h3>💰 Resumen económico</h3>
<div class="card">
    <p><strong>Recompensa total:</strong> <?php echo MONEDA . ' ' . number_format($totalRecompensa, 0, ',', '.'); ?></p>
    <p><strong>Número de misiones:</strong> <?php echo count($misionesFiltradas); ?></p>
</div>

<!-- He añadido esto -->

<?php if ($misionMasCara !== null): ?>
    <div class="card">
        <p><strong>💎 Misión más lucrativa:</strong> <?php echo htmlspecialchars($misionMasCara['nombre']); ?>
        (<?php echo MONEDA . ' ' . number_format($misionMasCara['recompensa'], 0, ',', '.'); ?>)</p>
    </div>
<?php endif; ?>

<p><a href="index.php">← Volver a asignar otra misión</a></p>

<?php include 'includes/footer.php'; ?>