<?php
require_once __DIR__ . '/../services/AuthService.php';
class UserController {
    private AuthService $service;

    public function __construct(AuthService $service) {
        $this->service = $service;
    }

    public function register(): void {
        $error = null;
        $success = null;
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if(empty($name) || empty($email) || empty($password)) {
                $error = "Todos os campos são obrigatórios.";
            } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Formato de e-mail inválido.";
            } else{
                try {
                    $this->service->register($name, $email, $password);
                    $success = "Registrado com sucesso.";
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }
    }
}
