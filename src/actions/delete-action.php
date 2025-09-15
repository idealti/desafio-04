<?php

require_once('../connection.php');


$id = filter_input(INPUT_GET, 'id');

if ($id) {
    $sql = $conn->prepare("DELETE FROM tasks WHERE id = ?");
    $sql->bind_param("i", $id);
    $sql->execute();
   

    header('Location: ../index.php');
    exit;  
}
