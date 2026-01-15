<?php

// Registering routes
// Matching URLs
// Dispatching requests

namespace app\core;

class Router
{
    private static ?Router $instance = null;

   
    private static array $routes = [
        "GET" => [],
        "POST" => []
    ];

    
    private function __construct() {}  

 
    public static function getRouter(): Router
    {
        if (self::$instance === null) {
            self::$instance = new Router();
        }
        return self::$instance;
    }

    public function get(string $path, $callback)
    {
        self::$routes["GET"][$path] = $callback;
    }

  
    public function post(string $path, $callback)
    {
        self::$routes["POST"][$path] = $callback;
    }

  
    public function dispatch()
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        foreach (self::$routes[$method] as $path => $callback) {


            $routeRegex = preg_replace_callback('/{\w+(:([^}]+))?}/', function ($matches) {
                return isset($matches[2]) ? '(' . $matches[2] . ')' : '([a-zA-Z0-9_-]+)';
            }, $path);

            $routeRegex = '@^' . $routeRegex . '$@';

            if (preg_match($routeRegex, $uri, $matches)) {
                array_shift($matches); 

              
                if (is_callable($callback)) {
                    call_user_func_array($callback, $matches);
                    return;
                }

               
            }
        }

   
        if (isset(self::$routes["GET"]["/404"])) {
            call_user_func(self::$routes["GET"]["/404"]);
        } else {
            http_response_code(404);
            echo "404 Not Found";
        }
    }
}
