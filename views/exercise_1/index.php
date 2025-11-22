<?php
// Cargar controlador
require_once __DIR__ . '/../../controllers/Exercise_1_Controller.php';

// Inicializar controlador
$controller = new Exercise_1_Controller();
$action = $_GET['action'] ?? 'index';

// Procesar acciones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'agregar') {
        $controller->agregar();
        exit;
    } elseif ($action === 'eliminar') {
        $controller->eliminar();
        exit;
    } elseif ($action === 'completar') {
        $controller->completar();
        exit;
    }
}

// Obtener tareas
require_once __DIR__ . '/../../models/Exercise_1_Model.php';
$model = new Exercise_1_Model();
$tareas = $model->obtenerTodas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Tareas</title>
    <link href="../resources/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h1>Lista de Tareas</h1>

    <form method="POST" action="index.php?action=agregar">
        <div class="form-group">
            <input type="text" name="descripcion" placeholder="Nueva tarea..." required>
        </div>
        <button type="submit">Agregar Tarea</button>
    </form>

    <br>

    <?php if (empty($tareas)): ?>
        <div class="sin-tareas">No hay tareas. ¡Agrega una nueva!</div>
    <?php else: ?>
        <?php foreach ($tareas as $tarea): ?>
            <div class="tarea-item <?php echo $tarea['completada'] ? 'completada' : ''; ?>">
                <span class="tarea-texto"><?php echo htmlspecialchars($tarea['descripcion']); ?></span>
                
                <div class="tarea-acciones">
                    <form method="POST" action="index.php?action=completar" style="display: inline;">
                        <input type="hidden" name="id" value="<?php echo $tarea['id']; ?>">
                        <button type="submit" class="btn-completar">
                            <?php echo $tarea['completada'] ? 'Desmarcar' : 'Completar'; ?>
                        </button>
                    </form>
                    
                    <form method="POST" action="index.php?action=eliminar" style="display: inline;">
                        <input type="hidden" name="id" value="<?php echo $tarea['id']; ?>">
                        <button type="submit" class="btn-eliminar">Eliminar</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <a href="../../index.php">
        <button class="btn-volver">Volver al Menú</button>
    </a>
</div>
</body>
</html>
