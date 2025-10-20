<?php
use Src\Router;
use Src\Controllers\UserController;

require __DIR__ . '/../Src/Router.php';
require __DIR__ . '/../Src/Controller/UserController.php';


$route = new Router();
$userController = new UserController();

$router->add('GET', '/api/v1/users', [$userController, 'index']);
$router->add('GET', '/api/v1/users/1', fn() => $userController->show(1));

$router->run();
?>