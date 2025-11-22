<?php
// Cargar controlador
require_once __DIR__ . '/../../controllers/Exercise_7_Controller.php';

// Inicializar controlador
$controller = new Exercise_7_Controller();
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
require_once __DIR__ . '/../../models/Exercise_7_Model.php';
$model = new Exercise_7_Model();
$mes = isset($_GET['mes']) ? $_GET['mes'] : date('Y-m');
$eventos = $model->obtenerEventosPorMes($mes);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 7: Calendario de Eventos</title>
    <link href="../resources/css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="container">
        <h1>Calendario de Eventos</h1>
        
        <div class="card">
            <h2>Nuevo Evento</h2>
            <form method="POST" action="index.php?action=agregar">
                <div class="form-group">
                    <label>Título</label>
                    <input type="text" name="titulo" required>
                </div>
                <div class="form-group">
                    <label>Descripción</label>
                    <textarea name="descripcion"></textarea>
                </div>
                <div class="form-group">
                    <label>Fecha</label>
                    <input type="date" name="fecha" required>
                </div>
                <div class="form-group">
                    <label>Hora</label>
                    <input type="time" name="hora" required>
                </div>
                <button type="submit">Agregar Evento</button>
            </form>
        </div>
        
        <div class="card">
            <div class="navegacion">
                <a href="index.php?mes=<?php echo date('Y-m', strtotime($mes . '-01 -1 month')); ?>">
                    <button>Mes Anterior</button>
                </a>
                <h2><?php 
                    // Nombres de meses en español
                    $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                    $mesNumero = date('n', strtotime($mes . '-01')) - 1;
                    $anio = date('Y', strtotime($mes . '-01'));
                    echo $meses[$mesNumero] . ' ' . $anio;
                ?></h2>
                <a href="index.php?mes=<?php echo date('Y-m', strtotime($mes . '-01 +1 month')); ?>">
                    <button>Mes Siguiente</button>
                </a>
            </div>
            
            <div class="calendario">
                <div class="dia-semana">Dom</div>
                <div class="dia-semana">Lun</div>
                <div class="dia-semana">Mar</div>
                <div class="dia-semana">Mié</div>
                <div class="dia-semana">Jue</div>
                <div class="dia-semana">Vie</div>
                <div class="dia-semana">Sáb</div>
                
                <?php
                // Calcular días del calendario
                $primerDia = date('w', strtotime($mes . '-01'));
                $diasMes = date('t', strtotime($mes . '-01'));
                $mesAnterior = date('Y-m', strtotime($mes . '-01 -1 month'));
                $diasMesAnterior = date('t', strtotime($mesAnterior . '-01'));
                
                // Días del mes anterior
                for ($i = $primerDia - 1; $i >= 0; $i--) {
                    $dia = $diasMesAnterior - $i;
                    echo '<div class="dia otro-mes"><div class="dia-numero">' . $dia . '</div></div>';
                }
                
                // Días del mes actual
                for ($dia = 1; $dia <= $diasMes; $dia++) {
                    $fecha = $mes . '-' . str_pad($dia, 2, '0', STR_PAD_LEFT);
                    $eventosDia = array_filter($eventos, function($e) use ($fecha) {
                        return $e['fecha'] === $fecha;
                    });
                    
                    echo '<div class="dia">';
                    echo '<div class="dia-numero">' . $dia . '</div>';
                    foreach ($eventosDia as $evento) {
                        echo '<div class="evento" title="' . htmlspecialchars($evento['titulo']) . '">' . 
                             htmlspecialchars($evento['hora'] . ' - ' . substr($evento['titulo'], 0, 15)) . '</div>';
                    }
                    echo '</div>';
                }
                
                // Completar última fila
                $totalCeldas = $primerDia + $diasMes;
                $diasRestantes = 7 - ($totalCeldas % 7);
                if ($diasRestantes < 7) {
                    for ($dia = 1; $dia <= $diasRestantes; $dia++) {
                        echo '<div class="dia otro-mes"><div class="dia-numero">' . $dia . '</div></div>';
                    }
                }
                ?>
            </div>
        </div>
        
        <div class="card">
            <h2>Eventos del Mes</h2>
            <div class="eventos-lista">
                <?php if (empty($eventos)): ?>
                    <p>No hay eventos este mes.</p>
                <?php else: ?>
                    <?php foreach ($eventos as $evento): ?>
                        <div class="evento-item">
                            <strong><?php echo htmlspecialchars($evento['titulo']); ?></strong>
                            <p><?php echo htmlspecialchars($evento['descripcion']); ?></p>
                            <small><?php echo date('d/m/Y', strtotime($evento['fecha'])); ?> a las <?php echo htmlspecialchars($evento['hora']); ?></small>
                            <form method="POST" action="index.php?action=eliminar" style="margin-top: 10px;">
                                <input type="hidden" name="id" value="<?php echo $evento['id']; ?>">
                                <input type="hidden" name="mes" value="<?php echo $mes; ?>">
                                <button type="submit" class="btn-eliminar">Eliminar</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <a href="../../index.php"><button class="btn-volver">Volver al Menú</button></a>
    </div>
</body>
</html>
