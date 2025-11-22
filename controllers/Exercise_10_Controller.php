<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Exercise_10_Model.php';

class Exercise_10_Controller extends BaseController {
    private $model;
    
    public function __construct() {
        $this->model = new Exercise_10_Model();
    }
    
    // Muestra la lista de encuestas
    public function index() {
        $encuestas = $this->model->obtenerTodas();
        $this->render('exercise_10/index', ['encuestas' => $encuestas]);
    }
    
    // Crea una nueva encuesta
    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = $_POST['titulo'] ?? '';
            $preguntas = $_POST['preguntas'] ?? [];
            $this->model->crear($titulo, $preguntas);
            header('Location: index.php');
            exit;
        }
        $this->render('exercise_10/crear');
    }
    
    // Responde una encuesta
    public function responder() {
        $id = $_GET['id'] ?? 0;
        $encuesta = $this->model->obtenerPorId($id);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $respuestas = $_POST['respuestas'] ?? [];
            $this->model->agregarRespuestas($id, $respuestas);
            header('Location: resultados.php?id=' . $id);
            exit;
        }
        
        $this->render('exercise_10/responder', ['encuesta' => $encuesta]);
    }
    
    // Muestra los resultados de una encuesta
    public function resultados() {
        $id = $_GET['id'] ?? 0;
        $encuesta = $this->model->obtenerPorId($id);
        $resultados = $this->model->obtenerResultados($id);
        $this->render('exercise_10/resultados', ['encuesta' => $encuesta, 'resultados' => $resultados]);
    }
    
    // Elimina una encuesta por ID
    public function eliminar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            $this->model->eliminar($id);
            header('Location: index.php');
            exit;
        }
    }
}
