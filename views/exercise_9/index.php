<?php
// Obtener nivel de dificultad
$nivel = isset($_GET['nivel']) ? $_GET['nivel'] : 'facil';

// Procesar petición AJAX para iniciar juego
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'iniciar') {
    require_once __DIR__ . '/../../models/Exercise_9_Model.php';
    $model = new Exercise_9_Model();
    $nivel = $_POST['nivel'] ?? 'facil';
    $cartas = $model->generarCartas($nivel);
    header('Content-Type: application/json');
    echo json_encode(['cartas' => $cartas]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 9: Juego de Memoria</title>
    <link href="../resources/css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="container">
        <h1>Juego de Memoria</h1>
        
        <div class="controles">
            <select id="nivel">
                <option value="facil" <?php echo $nivel === 'facil' ? 'selected' : ''; ?>>Fácil (4 pares)</option>
                <option value="medio" <?php echo $nivel === 'medio' ? 'selected' : ''; ?>>Medio (6 pares)</option>
                <option value="dificil" <?php echo $nivel === 'dificil' ? 'selected' : ''; ?>>Difícil (8 pares)</option>
            </select>
            <button onclick="iniciarJuego()">Nuevo Juego</button>
        </div>
        
        <div class="estadisticas">
            <div>Movimientos: <span id="movimientos">0</span></div>
            <div>Pares encontrados: <span id="pares">0</span></div>
        </div>
        
        <div id="tablero" class="tablero <?php echo $nivel; ?>"></div>
        
        <a href="../../index.php"><button class="btn-volver">Volver al Menú</button></a>
    </div>
    
    <script>
        let cartas = [];
        let cartasReveladas = [];
        let movimientos = 0;
        let paresEncontrados = 0;
        let bloqueado = false;
        
        function iniciarJuego() {
            const nivel = document.getElementById('nivel').value;
            const tablero = document.getElementById('tablero');
            tablero.className = 'tablero ' + nivel;
            
            fetch('index.php?action=iniciar', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'nivel=' + nivel
            })
            .then(r => r.json())
            .then(data => {
                cartas = data.cartas;
                cartasReveladas = [];
                movimientos = 0;
                paresEncontrados = 0;
                bloqueado = false;
                actualizarEstadisticas();
                renderizarTablero();
            });
        }
        
        function renderizarTablero() {
            const tablero = document.getElementById('tablero');
            tablero.innerHTML = '';
            
            cartas.forEach((carta, index) => {
                const div = document.createElement('div');
                div.className = 'carta';
                if (carta.revelada) div.classList.add('revelada');
                if (carta.emparejada) div.classList.add('emparejada');
                div.textContent = carta.revelada || carta.emparejada ? carta.emoji : '?';
                div.onclick = () => revelarCarta(index);
                tablero.appendChild(div);
            });
        }
        
        function revelarCarta(index) {
            if (bloqueado || cartas[index].revelada || cartas[index].emparejada) return;
            
            cartas[index].revelada = true;
            cartasReveladas.push(index);
            movimientos++;
            actualizarEstadisticas();
            renderizarTablero();
            
            if (cartasReveladas.length === 2) {
                bloqueado = true;
                setTimeout(() => {
                    const [i1, i2] = cartasReveladas;
                    if (cartas[i1].emoji === cartas[i2].emoji) {
                        cartas[i1].emparejada = true;
                        cartas[i2].emparejada = true;
                        paresEncontrados++;
                        actualizarEstadisticas();
                        
                        if (paresEncontrados === cartas.length / 2) {
                            alert('¡Felicidades! Has completado el juego en ' + movimientos + ' movimientos.');
                        }
                    } else {
                        cartas[i1].revelada = false;
                        cartas[i2].revelada = false;
                    }
                    cartasReveladas = [];
                    bloqueado = false;
                    renderizarTablero();
                }, 1000);
            }
        }
        
        function actualizarEstadisticas() {
            document.getElementById('movimientos').textContent = movimientos;
            document.getElementById('pares').textContent = paresEncontrados;
        }
        
        // Iniciar juego al cargar
        window.onload = iniciarJuego;
    </script>
</body>
</html>
