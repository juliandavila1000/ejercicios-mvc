<?php
// Cargar controlador
require_once __DIR__ . '/../../controllers/Exercise_4_Controller.php';

// Inicializar controlador
$controller = new Exercise_4_Controller();
$action = $_GET['action'] ?? 'index';

// Procesar acciones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'agregar') {
        $controller->agregar();
        exit;
    } elseif ($action === 'eliminar') {
        $controller->eliminar();
        exit;
    }
}

// Obtener datos
require_once __DIR__ . '/../../models/Exercise_4_Model.php';
$model = new Exercise_4_Model();
$gastos = $model->obtenerTodos();
$resumen = $model->obtenerResumenMensual();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4: Gestor de Gastos</title>
    <link href="../resources/css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="container">
        <h1>Gestor de Gastos</h1>
        
        <div class="card">
            <h2>Agregar Nuevo Gasto</h2>
            <form method="POST" action="index.php?action=agregar">
                <div class="form-group">
                    <label>Descripción</label>
                    <input type="text" name="descripcion" required>
                </div>
                <div class="form-group">
                    <label>Monto ($)</label>
                    <input type="number" name="monto" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label>Categoría</label>
                    <select name="categoria" required>
                        <option value="Alimentación">Alimentación</option>
                        <option value="Transporte">Transporte</option>
                        <option value="Entretenimiento">Entretenimiento</option>
                        <option value="Salud">Salud</option>
                        <option value="Educación">Educación</option>
                        <option value="Otros">Otros</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Fecha</label>
                    <input type="date" name="fecha" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <button type="submit">Agregar Gasto</button>
            </form>
        </div>
        
        <div class="card">
            <h2>Resumen del Mes Actual</h2>
            <div class="resumen">
                <?php foreach ($resumen['porCategoria'] as $categoria => $total): ?>
                    <div class="resumen-item">
                        <strong><?php echo htmlspecialchars($categoria); ?></strong>
                        <span>$<?php echo number_format($total, 2); ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="resumen-item total">
                    <strong>Total del Mes</strong>
                    <span>$<?php echo number_format($resumen['total'], 2); ?></span>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2>Historial de Gastos</h2>
            <?php if (empty($gastos)): ?>
                <p>No hay gastos registrados.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Descripción</th>
                            <th>Categoría</th>
                            <th>Monto</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($gastos as $gasto): ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($gasto['fecha'])); ?></td>
                                <td><?php echo htmlspecialchars($gasto['descripcion']); ?></td>
                                <td><?php echo htmlspecialchars($gasto['categoria']); ?></td>
                                <td>$<?php echo number_format($gasto['monto'], 2); ?></td>
                                <td>
                                    <form method="POST" action="index.php?action=eliminar" style="display: inline;">
                                        <input type="hidden" name="id" value="<?php echo $gasto['id']; ?>">
                                        <button type="submit" class="btn-eliminar">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <a href="../../index.php"><button class="btn-volver">Volver al Menú</button></a>
    </div>
</body>
</html>
