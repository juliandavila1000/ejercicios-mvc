<?php
// Cargar modelo
require_once __DIR__ . '/../../models/Exercise_2_Model.php';

// Inicializar modelo
$model = new Exercise_2_Model();
$resultado = null;

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $monto = floatval($_POST['monto'] ?? 0);
    $porcentaje = floatval($_POST['porcentaje'] ?? 0);
    $resultado = $model->calcular($monto, $porcentaje);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Propinas</title>
    <link href="../resources/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Calculadora de Propinas</h1>
        
        <form method="POST" action="index.php">
            <div class="form-group">
                <label>Monto de la cuenta ($)</label>
                <input type="number" name="monto" step="0.01" min="0" placeholder="0.00" required>
            </div>
            <div class="form-group">
                <label>Porcentaje de propina (%)</label>
                <input type="number" name="porcentaje" step="0.1" min="0" max="100" placeholder="15" required>
            </div>
            <button type="submit">Calcular Propina</button>
        </form>
        
        <?php if ($resultado): ?>
            <div class="resultado">
                <h3>Resultado del Cálculo</h3>
                <div class="resultado-item">
                    <span>Monto de la cuenta:</span>
                    <span>$<?php echo number_format($resultado['monto'], 2); ?></span>
                </div>
                <div class="resultado-item">
                    <span>Propina (<?php echo $resultado['porcentaje']; ?>%):</span>
                    <span>$<?php echo number_format($resultado['propina'], 2); ?></span>
                </div>
                <div class="resultado-item">
                    <span>Total a pagar:</span>
                    <span>$<?php echo number_format($resultado['total'], 2); ?></span>
                </div>
            </div>
        <?php endif; ?>
        
        <a href="../../index.php"><button class="btn-volver">Volver al Menú</button></a>
    </div>
</body>
</html>
