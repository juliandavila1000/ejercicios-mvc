<?php
// Cargar modelo
require_once __DIR__ . '/../../models/Exercise_3_Model.php';

// Inicializar modelo
$model = new Exercise_3_Model();
$password = null;

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $longitud = intval($_POST['longitud'] ?? 12);
    $incluirMayusculas = isset($_POST['mayusculas']);
    $incluirMinusculas = isset($_POST['minusculas']);
    $incluirNumeros = isset($_POST['numeros']);
    $incluirEspeciales = isset($_POST['especiales']);
    
    $password = $model->generar($longitud, $incluirMayusculas, $incluirMinusculas, $incluirNumeros, $incluirEspeciales);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador de Contraseñas</title>
    <link href="../resources/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Generador de Contraseñas Seguras</h1>
        
        <form method="POST" action="index.php">
            <div class="form-group">
                <label>Longitud de la contraseña</label>
                <input type="number" name="longitud" min="4" max="128" value="12" required>
            </div>
            
            <div class="form-group">
                <label>Tipos de caracteres a incluir:</label>
                <div class="checkbox-group">
                    <label><input type="checkbox" name="mayusculas" checked> Mayúsculas (A-Z)</label>
                </div>
                <div class="checkbox-group">
                    <label><input type="checkbox" name="minusculas" checked> Minúsculas (a-z)</label>
                </div>
                <div class="checkbox-group">
                    <label><input type="checkbox" name="numeros" checked> Números (0-9)</label>
                </div>
                <div class="checkbox-group">
                    <label><input type="checkbox" name="especiales" checked> Caracteres especiales (!@#$...)</label>
                </div>
            </div>
            
            <button type="submit">Generar Contraseña</button>
        </form>
        
        <?php if ($password): ?>
            <div class="password-result">
                <h3>Tu contraseña generada:</h3>
                <div class="password-display" id="passwordDisplay">
                    <?php echo htmlspecialchars($password); ?>
                </div>
                <button class="btn-copiar" onclick="copiarPassword()">Copiar Contraseña</button>
            </div>
        <?php endif; ?>
        
        <a href="../../index.php"><button class="btn-volver">Volver al Menú</button></a>
    </div>
    
    <script>
        function copiarPassword() {
            const password = document.getElementById('passwordDisplay').textContent;
            navigator.clipboard.writeText(password).then(() => {
                alert('Contraseña copiada al portapapeles');
            });
        }
    </script>
</body>
</html>
