<?php

require_once('../connection.php');

$id = filter_input(INPUT_POST,'id');
$status = filter_input(INPUT_POST,'status');

if($id && $status){
    $sql = $conn->prepare("UPDATE tasks SET status = ? WHERE id = ?");
    $sql->bind_param("si", $status, $id);
    $sql->execute();

    echo json_encode(['success' => true]);
    exit;
}else{
    echo json_encode(['success' => false]);
    exit;
}



