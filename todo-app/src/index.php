<?php

session_start();

require_once __DIR__ . '/config/connection.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Task.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/TaskRepository.php';
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/services/TaskService.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/TaskController.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$publicRoutes = ['/login', '/register'];

if (!in_array($path, $publicRoutes) && !isset($_SESSION['user_id'])) {
    header('Location: /login');
    exit;
}

$userRepository = new UserRepository($conn);
$authService = new AuthService($userRepository);
$userController = new UserController($authService);

$taskRepository = new TaskRepository($conn);
$taskService = new TaskService($taskRepository);
$taskController = new TaskController($taskService);

switch ($path) {
    case '/login':
        $userController->login();
        break;
    case '/register':
        $userController->register();
        break;
    case '/logout':
        $userController->logout();
        break;
    case '/tasks':
    case '/':
        $taskController->index();
        break;
    case '/tasks/create':
        $taskController->create();
        break;
    case '/tasks/edit':
        $taskController->edit();
        break;
    case '/tasks/update':
        $taskController->update();
        break;
    case '/tasks/delete':
        $taskController->delete();
        break;
    case '/tasks/update-status':
        $taskController->updateStatus();
        break;
    default:
        http_response_code(404);
        $view = __DIR__ . '/views/404.php';
        require_once __DIR__ . '/views/layout.php';
        break;
}