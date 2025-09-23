<?php

class TaskController{
    private TaskService $service;
    private int $userId;

    public function __construct(TaskService $service){
        $this->service = $service;
        $this->userId = $_SESSION['user_id'] ?? 0;
    }

    public function index(): void{
        $sortOption = $_GET['sort'] ?? 'date';
        $orderBy = ($sortOption === 'status') ? 'status DESC, created_at DESC' : 'created_at DESC';
        $tasks = $this->service->getUserTasks($this->userId, $orderBy);
        $view = __DIR__ . '/../views/tasks/tasks.php';
        require_once __DIR__ . '/../views/layout.php';
    }

    public function create(): void{
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            if (!empty($title)) {
                $this->service->createTask($this->userId, $title, $description);
            }
        }
        $sort = $_POST['sort'] ?? 'date';
        header('Location: /tasks?sort=' . urlencode($sort));
        exit;
    }

    public function edit(): void{
        $taskId = (int)($_GET['id'] ?? 0);
        $task = $this->service->getTaskById($taskId);
        if (!$task || $task->getUserId() !== $this->userId) {
            header('Location: /tasks');
            exit;
        }
        $view = __DIR__ . '/../views/tasks/task_form.php';
        require_once __DIR__ . '/../views/layout.php';
    }

    public function update(): void{
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $taskId = (int)($_POST['task_id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            if ($taskId > 0 && !empty($title)) {
                $this->service->updateTask($taskId, $title, $description, $this->userId);
            }
        }
        $sort = $_POST['sort'] ?? 'date';
        header('Location: /tasks?sort=' . urlencode($sort));
        exit;
    }

    public function delete(): void{
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $taskId = (int)($_POST['task_id'] ?? 0);
            if ($taskId > 0) {
                $this->service->deleteTask($taskId, $this->userId);
            }
        }
        $sort = $_POST['sort'] ?? 'date';
        header('Location: /tasks?sort=' . urlencode($sort));
        exit;
    }

    public function updateStatus(): void{
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $taskId = (int)($_POST['task_id'] ?? 0);
            if ($taskId > 0) {
                $this->service->toggleTaskStatus($taskId, $this->userId);
            }
        }
        $sort = $_POST['sort'] ?? 'date';
        header('Location: /tasks?sort=' . urlencode($sort));
        exit;
    }
}