<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Exercise_3_Model.php';

class Exercise_3_Controller extends BaseController {
    private $model;
    
    public function __construct() {
        $this->model = new Exercise_3_Model();
    }
    
    // Genera una contraseña aleatoria según los criterios seleccionados
    public function index() {
        $password = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $longitud = intval($_POST['longitud'] ?? 12);
            $incluirMayusculas = isset($_POST['mayusculas']);
            $incluirMinusculas = isset($_POST['minusculas']);
            $incluirNumeros = isset($_POST['numeros']);
            $incluirEspeciales = isset($_POST['especiales']);
            
            $password = $this->model->generar($longitud, $incluirMayusculas, $incluirMinusculas, $incluirNumeros, $incluirEspeciales);
        }
        
        $this->render('exercise_3/index', ['password' => $password]);
    }
}
