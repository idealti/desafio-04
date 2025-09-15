<?php
session_start();
require_once('connection.php');

if(isset($_POST['email']) && isset($_POST['password'])){
    
    $email = trim($_POST['email']);
    $senha = trim($_POST['password']);

    if(empty($email)){
        $erro = "Preencha seu email.";
    } else if(empty($senha)){
        $erro = "Preencha sua senha.";
    } else {
     
        $email = $conn->real_escape_string($email);
        $senha = $conn->real_escape_string($senha);

        $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$senha'";
        $result = $conn->query($sql);

        if($result && $result->num_rows == 1){
            $user = $result->fetch_assoc();

            $_SESSION['id'] = $user['id'];
            $_SESSION['name'] = $user['name'];

            header('Location: index.php');
            exit;
        } else {
            $erro = "Falha ao logar! E-mail ou senha incorretos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="./css/login.css">
</head>
<body>
    <form action="" method="POST">
        <h3>Login</h3>
        <h3>Organiza Fácil</h3>

        <?php if(isset($erro)) { echo "<p style='color:red;'>$erro</p>"; } ?>

        <label for="username">E-mail</label>
        <input type="text" id="username" name="email" placeholder="Digite seu email">

        <label for="password">Senha</label>
        <input type="password" id="password" name="password" placeholder="Digite sua senha">

        <button type="submit">Entrar</button>
       <div class="btnRegister">
            <p>Ainda não tem conta? <a href="register.php">Cadastre-se</a></p>
        </div>
    </form>
</body>
</html>
