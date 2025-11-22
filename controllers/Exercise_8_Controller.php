<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Exercise_8_Model.php';

class Exercise_8_Controller extends BaseController {
    private $model;
    
    public function __construct() {
        $this->model = new Exercise_8_Model();
    }
    
    // Muestra las recetas con filtros opcionales
    public function index() {
        $tipo = $_GET['tipo'] ?? 'Todos';
        $ingrediente = $_GET['ingrediente'] ?? '';
        $recetas = $this->model->buscar($tipo, $ingrediente);
        $tipos = $this->model->obtenerTipos();
        $this->render('exercise_8/index', ['recetas' => $recetas, 'tipos' => $tipos, 'tipoActual' => $tipo, 'ingrediente' => $ingrediente]);
    }
    
    // Crea una nueva receta
    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $tipo = $_POST['tipo'] ?? '';
            $ingredientes = $_POST['ingredientes'] ?? '';
            $instrucciones = $_POST['instrucciones'] ?? '';
            $this->model->crear($nombre, $tipo, $ingredientes, $instrucciones);
            header('Location: index.php');
            exit;
        }
    }
    
    // Elimina una receta por ID
    public function eliminar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            $this->model->eliminar($id);
            header('Location: index.php');
            exit;
        }
    }
}
