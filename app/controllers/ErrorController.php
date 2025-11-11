<?php
class ErrorController {
    
    public function show403() {
        http_response_code(403);
        $this->view('errors/403', [
            'titulo' => 'Acceso Denegado',
            'requested_url' => $_SERVER['REQUEST_URI'] ?? 'Desconocido'
        ]);
    }
    
    public function show404() {
        http_response_code(404);
        $this->view('errors/404', [
            'titulo' => 'Página No Encontrada',
            'requested_url' => $_SERVER['REQUEST_URI'] ?? 'Desconocido'
        ]);
    }
    
    public function show500() {
        http_response_code(500);
        $this->view('errors/500', [
            'titulo' => 'Error del Servidor',
            'requested_url' => $_SERVER['REQUEST_URI'] ?? 'Desconocido'
        ]);
    }
    
    private function view($view, $data = []) {
        // Extraer variables para la vista
        extract($data);
        
        $viewPath = dirname(__DIR__) . "/views/{$view}.php";
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            // Si la vista de error no existe, mostrar fallback
            $this->showFallbackError();
        }
    }
    
    private function showFallbackError() {
        $errorCode = http_response_code();
        $errorTitle = '';
        $errorMessage = '';
        
        switch ($errorCode) {
            case 403:
                $errorTitle = 'Acceso Denegado';
                $errorMessage = 'No tienes permisos para acceder a este recurso.';
                break;
            case 404:
                $errorTitle = 'Página No Encontrada';
                $errorMessage = 'La página que buscas no existe.';
                break;
            case 500:
                $errorTitle = 'Error del Servidor';
                $errorMessage = 'Ha ocurrido un error interno en el servidor.';
                break;
            default:
                $errorTitle = 'Error';
                $errorMessage = 'Ha ocurrido un error inesperado.';
        }
        
        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Error {$errorCode} • SIGA</title>
            <style>
                body { 
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                    text-align: center; 
                    padding: 50px; 
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    margin: 0;
                    min-height: 100vh;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    color: #333;
                }
                .error { 
                    background: white; 
                    padding: 3rem; 
                    border-radius: 15px; 
                    box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
                    max-width: 500px; 
                    margin: 0 auto; 
                }
                .error-code { 
                    font-size: 4rem; 
                    font-weight: bold; 
                    margin-bottom: 1rem; 
                    line-height: 1;
                }
                .error-403 { color: #e74c3c; }
                .error-404 { color: #f39c12; }
                .error-500 { color: #9b59b6; }
                h1 { 
                    color: #2c3e50; 
                    margin: 1rem 0 0.5rem 0;
                    font-size: 2rem;
                }
                p { 
                    color: #7f8c8d; 
                    font-size: 1.1rem;
                    line-height: 1.5;
                    margin-bottom: 2rem;
                }
                .btn {
                    padding: 0.75rem 1.5rem;
                    border: none;
                    border-radius: 8px;
                    text-decoration: none;
                    font-weight: 500;
                    transition: all 0.3s ease;
                    cursor: pointer;
                    display: inline-flex;
                    align-items: center;
                    gap: 0.5rem;
                    margin: 0 0.5rem;
                }
                .btn-primary {
                    background: #3498db;
                    color: white;
                }
                .btn-primary:hover {
                    background: #2980b9;
                    transform: translateY(-2px);
                }
                .btn-secondary {
                    background: #95a5a6;
                    color: white;
                }
                .btn-secondary:hover {
                    background: #7f8c8d;
                    transform: translateY(-2px);
                }
                .error-icon {
                    font-size: 3rem;
                    margin-bottom: 1rem;
                }
                .error-403 .error-icon { color: #e74c3c; }
                .error-404 .error-icon { color: #f39c12; }
                .error-500 .error-icon { color: #9b59b6; }
            </style>
            <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css\">
        </head>
        <body>
            <div class='error'>
                <div class='error-icon " . ($errorCode === 403 ? 'error-403' : ($errorCode === 404 ? 'error-404' : 'error-500')) . "'>
                    " . ($errorCode === 403 ? '<i class=\"fas fa-ban\"></i>' : ($errorCode === 404 ? '<i class=\"fas fa-exclamation-triangle\"></i>' : '<i class=\"fas fa-exclamation-circle\"></i>')) . "
                </div>
                <div class='error-code " . ($errorCode === 403 ? 'error-403' : ($errorCode === 404 ? 'error-404' : 'error-500')) . "'>" . $errorCode . "</div>
                <h1>" . $errorTitle . "</h1>
                <p>" . $errorMessage . "</p>
                <div>
                    <a href='/SIGA/' class='btn btn-primary'>
                        <i class=\"fas fa-home\"></i> Ir al Inicio
                    </a>
                    <button onclick=\"history.back()\" class='btn btn-secondary'>
                        <i class=\"fas fa-arrow-left\"></i> Volver Atrás
                    </button>
                </div>
            </div>
        </body>
        </html>";
        exit;
    }
}