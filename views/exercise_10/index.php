<?php
// Cargar controlador
require_once __DIR__ . '/../../controllers/Exercise_10_Controller.php';

// Inicializar controlador
$controller = new Exercise_10_Controller();
$action = $_GET['action'] ?? 'index';

// Procesar eliminación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'eliminar') {
    $controller->eliminar();
    exit;
}

// Obtener datos
require_once __DIR__ . '/../../models/Exercise_10_Model.php';
$model = new Exercise_10_Model();
$encuestas = $model->obtenerTodas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 10: Plataforma de Encuestas</title>
    <link href="../resources/css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="container">
        <h1>Plataforma de Encuestas</h1>
        
        <div class="card">
            <a href="crear.php"><button>Crear Nueva Encuesta</button></a>
        </div>
        
        <div class="card">
            <h2>Encuestas Disponibles</h2>
            <?php if (empty($encuestas)): ?>
                <p>No hay encuestas. ¡Crea una nueva!</p>
            <?php else: ?>
                <div class="encuestas-lista">
                    <?php foreach ($encuestas as $encuesta): ?>
                        <div class="encuesta-item">
                            <div class="encuesta-titulo"><?php echo htmlspecialchars($encuesta['titulo']); ?></div>
                            <p>Preguntas: <?php echo count($encuesta['preguntas']); ?> | Respuestas: <?php echo count($encuesta['respuestas']); ?></p>
                            <div class="encuesta-acciones">
                                <a href="responder.php?id=<?php echo $encuesta['id']; ?>">
                                    <button>Responder</button>
                                </a>
                                <a href="resultados.php?id=<?php echo $encuesta['id']; ?>">
                                    <button>Resultados</button>
                                </a>
                                <form method="POST" action="index.php?action=eliminar" style="display: inline;">
                                    <input type="hidden" name="id" value="<?php echo $encuesta['id']; ?>">
                                    <button type="submit" class="btn-eliminar">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <a href="../../index.php"><button class="btn-volver">Volver al Menú</button></a>
    </div>
</body>
</html>
