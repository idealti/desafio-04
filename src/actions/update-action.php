<?php
session_start(); 
require_once('../connection.php');

$titleDescription = filter_input(INPUT_POST, 'title-description');
$description = filter_input(INPUT_POST, 'description');
$id = filter_input(INPUT_POST, 'id');

if ($titleDescription && $id) { 
    $userId = $_SESSION['id']; 

   
    $sql = $conn->prepare("UPDATE tasks SET user_id = ?, title = ?, description = ? WHERE id = ?");
    $sql->bind_param("issi", $userId, $titleDescription, $description, $id);
    $sql->execute();

    header('Location: ../index.php');
    exit;
}
