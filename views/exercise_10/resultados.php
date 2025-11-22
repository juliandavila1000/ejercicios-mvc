<?php
// Cargar modelo
require_once __DIR__ . '/../../models/Exercise_10_Model.php';

// Obtener ID
$id = $_GET['id'] ?? 0;

// Inicializar modelo
$model = new Exercise_10_Model();

// Obtener datos
$encuesta = $model->obtenerPorId($id);
$resultados = $model->obtenerResultados($id);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de Encuesta</title>
    <link href="../resources/css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="container">
        <h1>Resultados: <?php echo htmlspecialchars($encuesta['titulo']); ?></h1>
        
        <?php foreach ($resultados as $resultado): ?>
            <div class="resultado-item">
                <h3><?php echo htmlspecialchars($resultado['pregunta']); ?></h3>
                <?php 
                // Calcular porcentajes
                $total = array_sum($resultado['opciones']);
                foreach ($resultado['opciones'] as $opcion => $cantidad): 
                    $porcentaje = $total > 0 ? ($cantidad / $total) * 100 : 0;
                ?>
                    <div class="opcion-resultado">
                        <strong><?php echo htmlspecialchars($opcion); ?></strong>: <?php echo $cantidad; ?> respuesta(s)
                        <div class="barra" style="width: <?php echo $porcentaje; ?>%;">
                            <?php echo number_format($porcentaje, 1); ?>%
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <br>
        
        <a href="index.php"><button>Volver</button></a>
    </div>
</body>
</html>
