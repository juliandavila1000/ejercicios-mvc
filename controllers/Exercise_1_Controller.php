<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Exercise_1_Model.php';

class Exercise_1_Controller extends BaseController {
    private $model;
    
    public function __construct() {
        $this->model = new Exercise_1_Model();
    }
    
    // Muestra la lista de tareas
    public function index() {
        $tareas = $this->model->obtenerTodas();
        $this->render('exercise_1/index', ['tareas' => $tareas]);
    }
    
    // Agrega una nueva tarea
    public function agregar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $descripcion = $_POST['descripcion'] ?? '';
            if (!empty($descripcion)) {
                $this->model->agregar($descripcion);
            }
            header('Location: index.php');
            exit;
        }
    }
    
    // Elimina una tarea por ID
    public function eliminar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            $this->model->eliminar($id);
            header('Location: index.php');
            exit;
        }
    }
    
    // Marca o desmarca una tarea como completada
    public function completar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            $this->model->marcarCompletada($id);
            header('Location: index.php');
            exit;
        }
    }
}
