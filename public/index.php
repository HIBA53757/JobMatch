<?php

use app\core\Router;


include __DIR__ . '/../vendor/autoload.php';

$router = Router::getRouter();


$router->get("/user", function(){
    include __DIR__ . '/../views/user.php';
    
});





$router->get("/404", function(){
    echo "404";
});


$router->post("/add", function(){
    print_r($_POST);
});


$router->dispatch();
