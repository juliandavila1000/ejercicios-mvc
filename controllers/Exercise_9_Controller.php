<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Exercise_9_Model.php';

class Exercise_9_Controller extends BaseController {
    private $model;
    
    public function __construct() {
        $this->model = new Exercise_9_Model();
    }
    
    // Muestra el juego de memoria
    public function index() {
        $nivel = isset($_GET['nivel']) ? $_GET['nivel'] : 'facil';
        $this->render('exercise_9/index', ['nivel' => $nivel]);
    }
    
    // Genera las cartas para el juego (respuesta JSON)
    public function iniciar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nivel = $_POST['nivel'] ?? 'facil';
            $cartas = $this->model->generarCartas($nivel);
            $this->jsonResponse(['cartas' => $cartas]);
        }
    }
}
