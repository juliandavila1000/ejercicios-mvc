<?php
// Cargar controlador
require_once __DIR__ . '/../../controllers/Exercise_8_Controller.php';

// Inicializar controlador
$controller = new Exercise_8_Controller();
$action = $_GET['action'] ?? 'index';

// Procesar acciones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'crear') {
        $controller->crear();
        exit;
    } elseif ($action === 'eliminar') {
        $controller->eliminar();
        exit;
    }
}

// Obtener datos con filtros
require_once __DIR__ . '/../../models/Exercise_8_Model.php';
$model = new Exercise_8_Model();
$tipo = $_GET['tipo'] ?? 'Todos';
$ingrediente = $_GET['ingrediente'] ?? '';
$recetas = $model->buscar($tipo, $ingrediente);
$tipos = $model->obtenerTipos();
$tipoActual = $tipo;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 8: Plataforma de Recetas</title>
    <link href="../resources/css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="container">
        <h1>Plataforma de Recetas</h1>
        
        <div class="card">
            <h2>Nueva Receta</h2>
            <form method="POST" action="index.php?action=crear">
                <div class="form-group">
                    <label>Nombre de la Receta</label>
                    <input type="text" name="nombre" required>
                </div>
                <div class="form-group">
                    <label>Tipo de Comida</label>
                    <select name="tipo" required>
                        <?php foreach ($tipos as $t): ?>
                            <?php if ($t !== 'Todos'): ?>
                                <option value="<?php echo $t; ?>"><?php echo $t; ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Ingredientes</label>
                    <textarea name="ingredientes" placeholder="Lista los ingredientes separados por comas..." required></textarea>
                </div>
                <div class="form-group">
                    <label>Instrucciones</label>
                    <textarea name="instrucciones" placeholder="Describe los pasos para preparar la receta..." required></textarea>
                </div>
                <button type="submit">Guardar Receta</button>
            </form>
        </div>
        
        <div class="card">
            <h2>Buscar Recetas</h2>
            <form method="GET" action="index.php" class="filtros">
                <input type="text" name="ingrediente" placeholder="Buscar por ingrediente..." value="<?php echo htmlspecialchars($ingrediente); ?>">
                <select name="tipo">
                    <?php foreach ($tipos as $t): ?>
                        <option value="<?php echo $t; ?>" <?php echo $tipoActual === $t ? 'selected' : ''; ?>>
                            <?php echo $t; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Buscar</button>
            </form>
        </div>
        
        <div class="card">
            <h2>Recetas (<?php echo count($recetas); ?>)</h2>
            <?php if (empty($recetas)): ?>
                <p>No hay recetas. ¡Crea una nueva!</p>
            <?php else: ?>
                <div class="recetas-grid">
                    <?php foreach ($recetas as $receta): ?>
                        <div class="receta-card">
                            <div class="receta-nombre"><?php echo htmlspecialchars($receta['nombre']); ?></div>
                            <span class="receta-tipo"><?php echo htmlspecialchars($receta['tipo']); ?></span>
                            <div class="receta-seccion">
                                <strong>Ingredientes:</strong>
                                <p><?php echo nl2br(htmlspecialchars($receta['ingredientes'])); ?></p>
                            </div>
                            <div class="receta-seccion">
                                <strong>Instrucciones:</strong>
                                <p><?php echo nl2br(htmlspecialchars($receta['instrucciones'])); ?></p>
                            </div>
                            <form method="POST" action="index.php?action=eliminar" style="margin-top: 10px;">
                                <input type="hidden" name="id" value="<?php echo $receta['id']; ?>">
                                <button type="submit" class="btn-eliminar">Eliminar</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <a href="../../index.php"><button class="btn-volver">Volver al Menú</button></a>
    </div>
</body>
</html>
