<?php
// Cargar controlador
require_once __DIR__ . '/../../controllers/Exercise_5_Controller.php';

// Inicializar controlador
$controller = new Exercise_5_Controller();
$action = $_GET['action'] ?? 'index';

// Procesar acciones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'reservar') {
        $controller->reservar();
        exit;
    } elseif ($action === 'cancelar') {
        $controller->cancelar();
        exit;
    }
}

// Obtener datos
require_once __DIR__ . '/../../models/Exercise_5_Model.php';
$model = new Exercise_5_Model();
$reservas = $model->obtenerTodas();
$disponibilidad = $model->obtenerDisponibilidad();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 5: Sistema de Reservas</title>
    <link href="../resources/css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="container">
        <h1>Sistema de Reservas</h1>
        
        <?php if (isset($_GET['mensaje'])): ?>
            <div class="mensaje <?php echo $_GET['mensaje'] === 'reservado' ? 'exito' : 'error'; ?>">
                <?php echo $_GET['mensaje'] === 'reservado' ? 'Reserva confirmada exitosamente' : 'Error: El horario no está disponible'; ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <h2>Nueva Reserva</h2>
            <form method="POST" action="index.php?action=reservar">
                <div class="form-group">
                    <label>Fecha</label>
                    <input type="date" name="fecha" min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group">
                    <label>Hora</label>
                    <select name="hora" required>
                        <?php foreach ($disponibilidad[date('Y-m-d')] ?? [] as $hora => $disp): ?>
                            <option value="<?php echo $hora; ?>"><?php echo $hora; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <button type="submit">Confirmar Reserva</button>
            </form>
        </div>
        
        <div class="card">
            <h2>Disponibilidad (Próximos 7 días)</h2>
            <?php foreach ($disponibilidad as $fecha => $horarios): ?>
                <h3 style="margin-top: 15px; color: #666;"><?php echo date('d/m/Y', strtotime($fecha)); ?></h3>
                <div class="disponibilidad">
                    <?php foreach ($horarios as $hora => $disponible): ?>
                        <div class="slot <?php echo $disponible ? 'disponible' : 'ocupado'; ?>">
                            <?php echo $hora; ?><br>
                            <small><?php echo $disponible ? 'Disponible' : 'Ocupado'; ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="card">
            <h2>Mis Reservas</h2>
            <?php 
            // Filtrar reservas activas
            $reservasActivas = array_filter($reservas, function($r) { return !$r['cancelada']; });
            if (empty($reservasActivas)): ?>
                <p>No tienes reservas activas.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservasActivas as $reserva): ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($reserva['fecha'])); ?></td>
                                <td><?php echo htmlspecialchars($reserva['hora']); ?></td>
                                <td><?php echo htmlspecialchars($reserva['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($reserva['email']); ?></td>
                                <td>
                                    <form method="POST" action="index.php?action=cancelar" style="display: inline;">
                                        <input type="hidden" name="id" value="<?php echo $reserva['id']; ?>">
                                        <button type="submit" class="btn-cancelar">Cancelar</button>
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
