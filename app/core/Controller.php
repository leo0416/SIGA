<?php
class Controller {
    protected function view($view, $data = []) {
        // Pasar BASE_URL a todas las vistas
        $data['base_url'] = BASE_URL;
        extract($data);
        
        // Usar ruta absoluta basada en la ubicación de este archivo
        $viewPath = dirname(__DIR__) . "/views/{$view}.php";
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("Vista no encontrada: {$viewPath}");
        }
    }
    
    protected function redirect($url) {
        header("Location: " . BASE_URL . $url);
        exit;
    }
}