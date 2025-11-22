<?php
// Cargar modelo
require_once __DIR__ . '/../../models/Exercise_10_Model.php';

// Obtener ID
$id = $_GET['id'] ?? 0;

// Inicializar modelo
$model = new Exercise_10_Model();

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $respuestas = $_POST['respuestas'] ?? [];
    $model->agregarRespuestas($id, $respuestas);
    header('Location: resultados.php?id=' . $id);
    exit;
}

// Obtener encuesta
$encuesta = $model->obtenerPorId($id);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responder Encuesta</title>
    <link href="../resources/css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="container">
        <h1><?php echo htmlspecialchars($encuesta['titulo']); ?></h1>
        
        <form method="POST" action="responder.php?id=<?php echo $encuesta['id']; ?>">
            <?php foreach ($encuesta['preguntas'] as $index => $pregunta): ?>
                <div class="form-group">
                    <label><?php echo ($index + 1) . '. ' . htmlspecialchars($pregunta); ?></label>
                    <textarea name="respuestas[<?php echo $index; ?>]" required></textarea>
                </div>
            <?php endforeach; ?>
            
            <button type="submit">Enviar Respuestas</button>
        </form>
        
        <a href="index.php"><button style="margin-top: 10px; background: #6c757d;">Volver</button></a>
    </div>
</body>
</html>
