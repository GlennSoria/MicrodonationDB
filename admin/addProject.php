<?php
include '../config.php';
$data = json_decode(file_get_contents("php://input"));
$conn->query("INSERT INTO projects(title,description,target_amount) VALUES('$data->title','$data->description',$data->target)");
echo json_encode(['success'=>true]);
?>