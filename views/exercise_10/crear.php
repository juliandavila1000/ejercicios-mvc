<?php
// Cargar controlador
require_once __DIR__ . '/../../controllers/Exercise_10_Controller.php';

// Inicializar controlador
$controller = new Exercise_10_Controller();

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->crear();
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Encuesta</title>
    <link href="../resources/css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="container">
        <h1>Crear Nueva Encuesta</h1>
        
        <form method="POST" action="crear.php">
            <div class="form-group">
                <label>Título de la Encuesta</label>
                <input type="text" name="titulo" required>
            </div>
            
            <div id="preguntas">
                <h2>Preguntas</h2>
                <div class="pregunta-item">
                    <input type="text" name="preguntas[]" placeholder="Escribe una pregunta..." required>
                </div>
            </div>
            
            <button type="button" onclick="agregarPregunta()">Agregar Pregunta</button>
            <button type="submit">Crear Encuesta</button>
        </form>
        
        <br>
        
        <a href="index.php"><button>Volver</button></a>
    </div>
    
    <script>
        function agregarPregunta() {
            const div = document.createElement('div');
            div.className = 'pregunta-item';
            div.innerHTML = '<input type="text" name="preguntas[]" placeholder="Escribe una pregunta..." required> ' +
                           '<button type="button" class="btn-eliminar" onclick="this.parentElement.remove()">Eliminar</button>';
            document.getElementById('preguntas').appendChild(div);
        }
    </script>
</body>
</html>
