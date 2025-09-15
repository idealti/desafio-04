<?php
session_start(); 
include 'connection.php';

if(!isset($_SESSION['name'])){
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['id'];

$sql = "SELECT * FROM tasks WHERE user_id = $user_id ORDER BY created_at ";
$result = $conn->query($sql);
$tasks = $result->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE <!DOCTYPE html>

<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title></title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>

<body>
    
    
    <section class="hero">
        <div class="top">
            <p class="usuario">Olá <?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'Visitante'; ?></p>
             <p class="logout">
                <a href="logout.php" class="logout-button">SAIR</a>
            </p>
        </div>
        <div class="content">
            <h2>Organiza Fácil</h2>
            <div class="task-container">
                <form action="actions/insert-action.php" method="POST">
                    <div class="task">
                        <input type="text" id="title-description" name="title-description" placeholder="Digite o título da tarefa" required>
                        <input type="text" id="description" name="description" placeholder="Digite a descrição da tarefa">
                        <button type="submit" class="confirm-button">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </form>

                <?php foreach ($tasks as $task): ?>
                    <div class="task-container-card">
                        <div class="item-controls">
                            <div class="task-control">

                                <p class="title-description"><?= $task['title'] ?> </p>


                                <p class="description"><?= $task['description'] ?></p>
                                <p class="form-date"><?= date('d/m/Y', strtotime($task['created_at'])) ?></p>
                                <div class="task-action">
                                    <input type="checkbox"
                                        name="progress"
                                        class="progress"
                                        <?= $task['status'] == 'concluida' ? 'checked' : '' ?>
                                        data-task-id="<?= $task['id'] ?>">
                                    <a class="action-button edit-button">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>


                                    <a href="actions/delete-action.php?id=<?= $task['id'] ?>"
                                        class="action-button delete-button"
                                        onclick="return confirm('Tem certeza que quer deletar?')">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>

                                </div>

                            </div>

                        </div>
                        <form action="actions/update-action.php" method="POST" class="to-do-form edit-task hidden">
                            <div class="task">
                                <input type="text" class="hidden" name="id" value="<?= $task['id'] ?>">
                                <input type="text"
                                    id="title-description"
                                    name="title-description"
                                    placeholder="Digite o título da tarefa"
                                    value="<?= $task['title'] ?> ">

                                <input type="text"
                                    id="description"
                                    name="description"
                                    placeholder="Digite a descrição da tarefa"
                                    value="<?= $task['description'] ?>">
                                <button type="submit" class="form-button confirm-button">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
        <div class="waves"></div>
    </section>

    <script src="js/script.js"></script>
</body>

</html>