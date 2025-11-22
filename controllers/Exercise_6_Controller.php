<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Exercise_6_Model.php';

class Exercise_6_Controller extends BaseController {
    private $model;
    
    public function __construct() {
        $this->model = new Exercise_6_Model();
    }
    
    // Muestra las notas con filtros opcionales
    public function index() {
        $categoria = $_GET['categoria'] ?? 'Todas';
        $busqueda = $_GET['busqueda'] ?? '';
        $notas = $this->model->obtenerNotas($categoria, $busqueda);
        $categorias = $this->model->obtenerCategorias();
        $this->render('exercise_6/index', ['notas' => $notas, 'categorias' => $categorias, 'categoriaActual' => $categoria, 'busqueda' => $busqueda]);
    }
    
    // Crea una nueva nota
    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = $_POST['titulo'] ?? '';
            $contenido = $_POST['contenido'] ?? '';
            $categoria = $_POST['categoria'] ?? 'General';
            $this->model->crear($titulo, $contenido, $categoria);
            header('Location: index.php');
            exit;
        }
    }
    
    // Elimina una nota por ID
    public function eliminar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            $this->model->eliminar($id);
            header('Location: index.php');
            exit;
        }
    }
}
