<?php
class Router {
    private $routes = [];
    
    public function add($method, $path, $handler) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler
        ];
    }
    
    public function get($path, $handler) {
        $this->add('GET', $path, $handler);
    }
    
    public function post($path, $handler) {
        $this->add('POST', $path, $handler);
    }
    
    public function dispatchWithUrl($requestUri) {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = $requestUri;
        
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $path) {
                $this->callHandler($route['handler']);
                return;
            }
        }
        
        $this->dispatch($method, $path);
    }
    
    public function dispatch($method = null, $path = null) {
        $method = $method ?? $_SERVER['REQUEST_METHOD'];
        $path = $path ?? parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        $basePath = BASE_URL;
        if (strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
        }
        
        $path = rtrim($path, '/');
        if ($path === '') {
            $path = '/';
        }
        
        if ($path === '/errors/403') {
            $this->showErrorPage(403);
            return;
        }
        
        if ($path === '/errors/404') {
            $this->showErrorPage(404);
            return;
        }
        
        foreach ($this->routes as $route) {
            if ($this->matchRoute($route, $method, $path)) {
                return;
            }
        }
        
        $this->handleNotFound($path);
    }
    
    private function matchRoute($route, $method, $path) {
        if ($route['method'] !== $method) {
            return false;
        }
        
        $routePath = $route['path'];
        
        if ($routePath === $path) {
            $this->callHandler($route['handler']);
            return true;
        }
        
        $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $routePath);
        $pattern = "#^" . $pattern . "$#";
        
        if (preg_match($pattern, $path, $matches)) {
            array_shift($matches);
            $this->callHandler($route['handler'], $matches);
            return true;
        }
        
        return false;
    }
    
    /**
     * Llama al handler (controlador@metodo) de forma robusta.
     * Intenta instanciar la clase normalmente; si falla por el constructor,
     * hace un fallback controlado para permitir log y diagnóstico.
     */
    private function callHandler($handler, $params = []) {
        if (is_string($handler)) {
            list($controller, $method) = explode('@', $handler);
            
            // Resolver clase con namespace si aplica
            $controllerClass = $this->resolveControllerClass($controller);
            
            // Verificar existencia
            if (!class_exists($controllerClass)) {
                error_log("Controlador no encontrado: $controllerClass");
                $this->handleNotFound("Controlador no encontrado: $controllerClass");
                return;
            }

            try {
                // Usamos Reflection para comprobar instanciabilidad y controlar errores
                $ref = new ReflectionClass($controllerClass);

                if (!$ref->isInstantiable()) {
                    error_log("Clase $controllerClass no es instanciable (abstract/interface). Intentando fallback.");
                    // Intento de fallback: crear instancia sin constructor
                    $controllerInstance = $ref->newInstanceWithoutConstructor();
                } else {
                    // Intento de instanciación normal
                    try {
                        $controllerInstance = $ref->newInstance();
                    } catch (Throwable $e) {
                        // Si la instanciación falló (p. ej. "Cannot call constructor"), lo registramos
                        error_log("Error al instanciar $controllerClass: " . $e->getMessage());
                        // Tratamos de crear la instancia sin ejecutar constructor (fallback)
                        $controllerInstance = $ref->newInstanceWithoutConstructor();
                        error_log("Instanciado $controllerClass sin constructor (fallback). Atención: pueden faltar inicializaciones.");
                    }
                }

                // Verificar método
                if (!method_exists($controllerInstance, $method)) {
                    error_log("Método no encontrado: $controllerClass::$method()");
                    $this->handleNotFound("Método no encontrado: $controllerClass::$method()");
                    return;
                }

                // Llamar al método con parámetros
                call_user_func_array([$controllerInstance, $method], $params);

            } catch (ReflectionException $re) {
                error_log("ReflectionException para $controllerClass: " . $re->getMessage());
                $this->handleNotFound("Error interno al cargar controlador: $controllerClass");
                return;
            } catch (Throwable $t) {
                // Capturar cualquier otro error y mostrar 500
                error_log("Excepción no capturada al invocar $controllerClass::$method - " . $t->getMessage());
                $this->showErrorPage(500);
                return;
            }

        } else {
            // handler es callable directo
            call_user_func_array($handler, $params);
        }
    }
    
    private function resolveControllerClass($controller) {
        if (strpos($controller, '/') !== false) {
            $parts = explode('/', $controller);
            $controllerName = end($parts);
            
            $namespaceParts = [];
            for ($i = 0; $i < count($parts) - 1; $i++) {
                // normalizamos mayúsculas/minúsculas si fuera necesario
                $namespaceParts[] = $parts[$i];
            }
            
            $namespace = implode('\\', $namespaceParts);
            return $namespace . '\\' . $controllerName;
        }
        
        // Si no hay subdirectorio, devolver tal cual (puede ser con o sin namespace)
        return $controller;
    }
    
    private function handleNotFound($path = '') {
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        
        $protectedPatterns = [
            '/^\/SIGA\/(app|storage|vendor|database)\//',
            '/^\/SIGA\/.*\.(sql|env|log|php|htaccess)$/',
            '/^\/SIGA\/(config|core|models|controllers)\//'
        ];
        
        foreach ($protectedPatterns as $pattern) {
            if (preg_match($pattern, $requestUri)) {
                $this->showErrorPage(403, $requestUri);
                return;
            }
        }
        
        $this->showErrorPage(404, $requestUri);
    }
    
    private function showErrorPage($errorCode, $requestedUrl = '') {
        http_response_code($errorCode);
        
        if (class_exists('ErrorController')) {
            try {
                $errRef = new ReflectionClass('ErrorController');
                if ($errRef->isInstantiable()) {
                    $errorController = $errRef->newInstance();
                    if ($errorCode === 403) $errorController->show403();
                    elseif ($errorCode === 404) $errorController->show404();
                    else $errorController->show500();
                } else {
                    // Fallback textual
                    echo "Error $errorCode";
                }
            } catch (Throwable $t) {
                error_log("Error mostrando página de error: " . $t->getMessage());
                echo "Error $errorCode";
            }
        } else {
            echo "Error $errorCode - " . ($errorCode === 403 ? 'Acceso Denegado' : ($errorCode === 404 ? 'Página No Encontrada' : 'Error del Servidor'));
        }
        exit;
    }
}
