<?php
include 'config.php';
$data = json_decode(file_get_contents("php://input"));
$conn->query("INSERT INTO donations(user_id,project_id,amount) VALUES($data->user_id,$data->project_id,$data->amount)");
$conn->query("UPDATE users SET wallet = wallet - $data->amount WHERE id=$data->user_id");
$conn->query("UPDATE projects SET current_amount = current_amount + $data->amount WHERE id=$data->project_id");
echo json_encode(['success'=>true]);
?>