<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Exercise_7_Model.php';

class Exercise_7_Controller extends BaseController {
    private $model;
    
    public function __construct() {
        $this->model = new Exercise_7_Model();
    }
    
    // Muestra el calendario de eventos del mes seleccionado
    public function index() {
        $mes = isset($_GET['mes']) ? $_GET['mes'] : date('Y-m');
        $eventos = $this->model->obtenerEventosPorMes($mes);
        $this->render('exercise_7/index', ['mes' => $mes, 'eventos' => $eventos]);
    }
    
    // Agrega un nuevo evento
    public function agregar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = $_POST['titulo'] ?? '';
            $descripcion = $_POST['descripcion'] ?? '';
            $fecha = $_POST['fecha'] ?? '';
            $hora = $_POST['hora'] ?? '';
            $this->model->agregarEvento($titulo, $descripcion, $fecha, $hora);
            header('Location: index.php?mes=' . substr($fecha, 0, 7));
            exit;
        }
    }
    
    // Elimina un evento por ID
    public function eliminar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            $mes = $_POST['mes'] ?? date('Y-m');
            $this->model->eliminarEvento($id);
            header('Location: index.php?mes=' . $mes);
            exit;
        }
    }
}
