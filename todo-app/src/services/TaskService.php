<?php

class TaskService{
    private TaskRepository $repository;

    public function __construct(TaskRepository $repository){
        $this->repository = $repository;
    }

    public function createTask(int $userId, string $title, string $description): bool{
        $task = new Task(null, $userId, $title, $description);
        return $this->repository->create($task);
    }

    public function getUserTasks(int $userId, ?string $orderBy = null): array
    {
        return $this->repository->findAllByUserId($userId, $orderBy ?? 'created_at DESC');
    }

    public function toggleTaskStatus(int $taskId, int $userId): bool
    {
        $task = $this->repository->findById($taskId);
        if ($task && $task->getUserId() === $userId) {
            $newStatus = $task->getStatus() === 'pending' ? 'done' : 'pending';
            $task->setStatus($newStatus);
            return $this->repository->updateStatus($task);
        }
        return false;
    }

    public function getTaskById(int $taskId): ?Task{
        return $this->repository->findById($taskId);
    }

    public function updateTask(int $taskId, string $title, string $description, int $userId): bool{
        $task = $this->repository->findById($taskId);
        if ($task && $task->getUserId() === $userId) {
            $task->setTitle($title);
            $task->setDescription($description);
            return $this->repository->updateContent($task);
        }
        return false;
    }
    public function deleteTask(int $taskId, int $userId): bool{
        $task = $this->repository->findById($taskId);
        if ($task && $task->getUserId() === $userId) {
            return $this->repository->delete($taskId);
        }
        return false;
    }
}