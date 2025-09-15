<?php
session_start(); 
require_once('../connection.php');


$titleDescription = filter_input(INPUT_POST, 'title-description');
$description = filter_input(INPUT_POST, 'description');

if($titleDescription) { 
   $userId = $_SESSION['id']; 
    $sql = $conn->prepare("INSERT INTO tasks (user_id, title, description) VALUES (?, ?, ?)");
    $sql->bind_param("iss", $userId, $titleDescription, $description);
    $sql->execute();

    header('Location: ../index.php');
    exit;
}
   


$registerName = filter_input(INPUT_POST, 'name');
$registerEmail = filter_input(INPUT_POST, 'email');
$registerPassword = filter_input(INPUT_POST, 'password');
if($registerName){
     $sql = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $sql->bind_param("sss", $registerName,$registerEmail,$registerPassword);
    $sql->execute();

    header('Location: ../login.php');
    exit;
};