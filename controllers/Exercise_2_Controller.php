<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Exercise_2_Model.php';

class Exercise_2_Controller extends BaseController {
    private $model;
    
    public function __construct() {
        $this->model = new Exercise_2_Model();
    }
    
    // Muestra el formulario y calcula la propina
    public function index() {
        $resultado = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $monto = floatval($_POST['monto'] ?? 0);
            $porcentaje = floatval($_POST['porcentaje'] ?? 0);
            $resultado = $this->model->calcular($monto, $porcentaje);
        }
        
        $this->render('exercise_2/index', ['resultado' => $resultado]);
    }
}
