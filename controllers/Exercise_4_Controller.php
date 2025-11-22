<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Exercise_4_Model.php';

class Exercise_4_Controller extends BaseController {
    private $model;
    
    public function __construct() {
        $this->model = new Exercise_4_Model();
    }
    
    // Muestra la lista de gastos y el resumen mensual
    public function index() {
        $gastos = $this->model->obtenerTodos();
        $resumen = $this->model->obtenerResumenMensual();
        $this->render('exercise_4/index', ['gastos' => $gastos, 'resumen' => $resumen]);
    }
    
    // Agrega un nuevo gasto
    public function agregar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $monto = floatval($_POST['monto'] ?? 0);
            $descripcion = $_POST['descripcion'] ?? '';
            $categoria = $_POST['categoria'] ?? 'Otros';
            $fecha = $_POST['fecha'] ?? date('Y-m-d');
            
            $this->model->agregar($monto, $descripcion, $categoria, $fecha);
            header('Location: index.php');
            exit;
        }
    }
    
    // Elimina un gasto por ID
    public function eliminar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            $this->model->eliminar($id);
            header('Location: index.php');
            exit;
        }
    }
}
