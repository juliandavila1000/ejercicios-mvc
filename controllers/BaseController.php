<?php
class BaseController {
    
    // Renderiza una vista con datos opcionales
    protected function render($view, $data = []) {
        extract($data);
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            echo "Vista no encontrada: $view";
        }
    }
    
    // Redirecciona a una URL
    protected function redirect($url) {
        header('Location: ' . $url);
        exit;
    }
    
    // Envía una respuesta JSON
    protected function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
