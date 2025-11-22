<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Exercise_5_Model.php';

class Exercise_5_Controller extends BaseController {
    private $model;
    
    public function __construct() {
        $this->model = new Exercise_5_Model();
    }
    
    // Muestra las reservas y disponibilidad
    public function index() {
        $reservas = $this->model->obtenerTodas();
        $disponibilidad = $this->model->obtenerDisponibilidad();
        $this->render('exercise_5/index', ['reservas' => $reservas, 'disponibilidad' => $disponibilidad]);
    }
    
    // Crea una nueva reserva
    public function reservar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fecha = $_POST['fecha'] ?? '';
            $hora = $_POST['hora'] ?? '';
            $nombre = $_POST['nombre'] ?? '';
            $email = $_POST['email'] ?? '';
            
            if ($this->model->crearReserva($fecha, $hora, $nombre, $email)) {
                header('Location: index.php?mensaje=reservado');
                exit;
            } else {
                header('Location: index.php?mensaje=error');
                exit;
            }
        }
    }
    
    // Cancela una reserva
    public function cancelar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            $this->model->cancelarReserva($id);
            header('Location: index.php');
            exit;
        }
    }
}
