<?php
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
        $view = __DIR__ . '/../views/auth/register.php';
        require_once __DIR__ . '/../views/layout.php';
    }

    public function login(): void {
        $error = null;
        if(isset($_SESSION['user_id'])) {
            header('Location: /tasks');
            exit;
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if(empty($email) || empty($password)) {
                $error = "E-mail e senha são obrigatórios";
            }else{
                try {
                    $user = $this->service->login($email, $password);
                    $_SESSION['user_id'] = $user->getId();
                    header('Location: /tasks');
                    exit;
                }catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }

        $view = __DIR__ . '/../views/auth/login.php';
        require_once __DIR__ . '/../views/layout.php';
    }
    public function logout(): void
    {
        session_unset();
        session_destroy();
        header('Location: /login');
        exit;
    }
}
