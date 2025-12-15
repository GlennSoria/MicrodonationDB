<?php
include 'config.php';
$data = json_decode(file_get_contents("php://input"));

$user_id = $data->user_id;
$amount = $data->amount;
$method = $data->method;

// Add to wallet
$conn->query("UPDATE users SET wallet = wallet + $amount WHERE id = $user_id");

// Optional: track transaction
$conn->query("INSERT INTO wallet_transactions (user_id, amount, type) VALUES ($user_id, $amount, '$method')");

echo json_encode(['success' => true]);
?>
