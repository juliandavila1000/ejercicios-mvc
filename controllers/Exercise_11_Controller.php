<?php
require_once __DIR__ . '/BaseController.php';

class Exercise_11_Controller extends BaseController {
    
    // Muestra el cronómetro
    public function index() {
        $this->render('exercise_11/index');
    }
}
