<?php
// Cargar controlador
require_once __DIR__ . '/../../controllers/Exercise_6_Controller.php';

// Inicializar controlador
$controller = new Exercise_6_Controller();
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
require_once __DIR__ . '/../../models/Exercise_6_Model.php';
$model = new Exercise_6_Model();
$categoria = $_GET['categoria'] ?? 'Todas';
$busqueda = $_GET['busqueda'] ?? '';
$notas = $model->obtenerNotas($categoria, $busqueda);
$categorias = $model->obtenerCategorias();
$categoriaActual = $categoria;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6: Gestor de Notas</title>
    <link href="../resources/css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="container">
        <h1>Gestor de Notas</h1>
        
        <div class="card">
            <h2>Nueva Nota</h2>
            <form method="POST" action="index.php?action=crear">
                <div class="form-group">
                    <label>Título</label>
                    <input type="text" name="titulo" required>
                </div>
                <div class="form-group">
                    <label>Contenido</label>
                    <textarea name="contenido" required></textarea>
                </div>
                <div class="form-group">
                    <label>Categoría</label>
                    <select name="categoria" required>
                        <?php foreach ($categorias as $cat): ?>
                            <?php if ($cat !== 'Todas'): ?>
                                <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit">Crear Nota</button>
            </form>
        </div>
        
        <div class="card">
            <h2>Filtros</h2>
            <form method="GET" action="index.php" class="filtros">
                <input type="text" name="busqueda" placeholder="Buscar notas..." value="<?php echo htmlspecialchars($busqueda); ?>">
                <select name="categoria">
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat; ?>" <?php echo $categoriaActual === $cat ? 'selected' : ''; ?>>
                            <?php echo $cat; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Filtrar</button>
            </form>
        </div>
        
        <div class="card">
            <h2>Mis Notas (<?php echo count($notas); ?>)</h2>
            <?php if (empty($notas)): ?>
                <p>No hay notas. ¡Crea una nueva!</p>
            <?php else: ?>
                <div class="notas-grid">
                    <?php foreach ($notas as $nota): ?>
                        <div class="nota-card">
                            <div class="nota-titulo"><?php echo htmlspecialchars($nota['titulo']); ?></div>
                            <div class="nota-contenido"><?php echo nl2br(htmlspecialchars($nota['contenido'])); ?></div>
                            <div class="nota-meta">
                                <span><?php echo htmlspecialchars($nota['categoria']); ?></span>
                                <span><?php echo date('d/m/Y', strtotime($nota['fechaCreacion'])); ?></span>
                            </div>
                            <form method="POST" action="index.php?action=eliminar" style="margin-top: 10px;">
                                <input type="hidden" name="id" value="<?php echo $nota['id']; ?>">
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
