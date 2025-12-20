<?php
include 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$user_id = $data['user_id'] ?? 0;
$account_name = $data['account_name'] ?? '';
$account_number = $data['account_number'] ?? '';
$bank_name = $data['bank_name'] ?? '';

if (!$user_id || !$account_number || !$bank_name || !$account_name) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO linked_banks (user_id, account_name, account_number, bank_name, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
$stmt->bind_param("isss", $user_id, $account_name, $account_number, $bank_name);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Bank account submitted for approval']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
