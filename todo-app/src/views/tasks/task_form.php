<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title mb-4">Editar Tarefa</h2>
                <form action="/tasks/update" method="POST">
                    <input type="hidden" name="task_id" value="<?= $task->getId() ?>">
                    <input type="hidden" name="sort" value="<?= htmlspecialchars($_GET['sort'] ?? 'date') ?>">
                    <div class="mb-3">
                        <label for="title" class="form-label">Título</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($task->getTitle()) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Descrição</label>
                        <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($task->getDescription()) ?></textarea>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="/tasks" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>