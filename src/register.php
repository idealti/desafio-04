<?php
require_once('connection.php');
?><!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="./css/login.css">
</head>
<body class="body-register">
  
    <form class="form-register" action="actions/insert-action.php" method="POST">
        <h3>Cadastro</h3>
        <label for="name">Nome Completo</label>
        <input type="text" id="name" name="name" placeholder="Digite nome completo" required>

        <label for="username">E-mail</label>
        <input type="text" id="username" name="email" placeholder="Digite seu email" required>

        <label for="password">Senha</label>
        <input type="password" id="password" name="password" placeholder="Digite sua senha" required>

        <button type="submit">Cadastrar</button>
        <div class="btnRegister">
            <p> Já tem conta? <a href="login.php">Ir para Login</a></p>
        </div>
    </form>
</body>
</html>
