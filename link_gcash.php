<?php
include 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$user_id = $data['user_id'] ?? 0;
$account_name = $data['account_name'] ?? '';
$account_number = $data['account_number'] ?? '';

if (!$user_id || !$account_number || !$account_name) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// GCash bank_name is fixed
$bank_name = 'GCASH';

$stmt = $conn->prepare("INSERT INTO linked_gcash (user_id, account_name, account_number, bank_name, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
$stmt->bind_param("isss", $user_id, $account_name, $account_number, $bank_name);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'GCash account submitted for approval']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
