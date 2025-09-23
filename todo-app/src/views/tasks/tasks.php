<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h3 class="card-title">Nova Tarefa</h3>
        <form action="/tasks/create" method="POST">
            <input type="hidden" name="sort" value="<?= htmlspecialchars($_GET['sort'] ?? 'date') ?>">
            <div class="mb-3">
                <label for="title" class="form-label">Título</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Descrição (Opcional)</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Adicionar Tarefa
            </button>
        </form>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Minhas Tarefas</h3>
    <div class="d-flex align-items-center gap-2">
        <span class="text-muted small">Ordenar por:</span>
        <?php $currentSort = $_GET['sort'] ?? 'date'; ?>
        <a href="/tasks?sort=date" class="btn btn-sm <?= $currentSort === 'date' ? 'btn-primary' : 'btn-outline-secondary' ?>">Data</a>
        <a href="/tasks?sort=status" class="btn btn-sm <?= $currentSort === 'status' ? 'btn-primary' : 'btn-outline-secondary' ?>">Status</a>
    </div>
</div>

<?php if (empty($tasks)): ?>
    <div class="alert alert-info text-center" role="alert">
        Você ainda não tem nenhuma tarefa. Comece adicionando uma acima!
    </div>
<?php else: ?>
    <div class="list-group">
        <?php foreach ($tasks as $task): ?>
            <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center flex-wrap">
                <div class="me-3 mb-2 mb-md-0">
                    <h5 class="mb-1 <?= $task->getStatus() === 'done' ? 'text-decoration-line-through text-muted' : '' ?>">
                        <?= htmlspecialchars($task->getTitle()) ?>
                    </h5>
                    <p class="mb-1 <?= $task->getStatus() === 'done' ? 'text-decoration-line-through text-muted' : '' ?>">
                        <?= htmlspecialchars($task->getDescription()) ?>
                    </p>
                    <small class="text-muted">
                        Criada em: <?= date('d/m/Y H:i', strtotime($task->getCreatedAt())) ?>
                        <?php
                        $createdAt = strtotime($task->getCreatedAt());
                        $updatedAt = strtotime($task->getUpdatedAt());
                        if ($updatedAt > $createdAt + 1):
                            ?>
                            <br> Atualizada em: <?= date('d/m/Y H:i', $updatedAt) ?>
                        <?php endif; ?>
                    </small>
                </div>
                <div class="d-flex gap-2">
                    <a href="/tasks/edit?id=<?= $task->getId() ?>" class="btn btn-primary btn-sm" title="Editar tarefa">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="/tasks/update-status" method="POST" class="m-0">
                        <input type="hidden" name="task_id" value="<?= $task->getId() ?>">
                        <input type="hidden" name="sort" value="<?= htmlspecialchars($_GET['sort'] ?? 'date') ?>">
                        <?php if ($task->getStatus() === 'pending'): ?>
                            <button type="submit" class="btn btn-success btn-sm" title="Marcar como concluída">
                                <i class="bi bi-check-lg"></i>
                            </button>
                        <?php else: ?>
                            <button type="submit" class="btn btn-warning btn-sm" title="Marcar como pendente">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </button>
                        <?php endif; ?>
                    </form>
                    <form action="/tasks/delete" method="POST" class="m-0">
                        <input type="hidden" name="task_id" value="<?= $task->getId() ?>">
                        <input type="hidden" name="sort" value="<?= htmlspecialchars($_GET['sort'] ?? 'date') ?>">
                        <button type="submit" class="btn btn-danger btn-sm" title="Excluir tarefa">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>