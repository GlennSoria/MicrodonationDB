<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json');

include 'config.php';

$data = json_decode(file_get_contents("php://input"), true);

$user_id = intval($data['user_id'] ?? 0);
$amount  = floatval($data['amount'] ?? 0);
$method  = $data['method'] ?? '';

if ($user_id <= 0 || $amount <= 0 || !in_array($method, ['bank', 'gcash'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

// CHECK APPROVED METHOD
if ($method === 'bank') {
    $stmt = $conn->prepare(
        "SELECT id FROM linked_banks WHERE user_id = ? AND status = 'approved' LIMIT 1"
    );
} else {
    $stmt = $conn->prepare(
        "SELECT id FROM linked_gcash WHERE user_id = ? AND status = 'approved' LIMIT 1"
    );
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => ucfirst($method) . ' account is not approved yet.'
    ]);
    exit;
}
$stmt->close();

// UPDATE WALLET
$stmt = $conn->prepare("UPDATE users SET wallet = wallet + ? WHERE id = ?");
$stmt->bind_param("di", $amount, $user_id);

if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Wallet update failed']);
    exit;
}
$stmt->close();

// LOG TRANSACTION
$stmt = $conn->prepare(
    "INSERT INTO wallet_transactions (user_id, amount, type, method, created_at)
     VALUES (?, ?, 'topup', ?, NOW())"
);
$stmt->bind_param("ids", $user_id, $amount, $method);
$stmt->execute();
$stmt->close();

echo json_encode(['success' => true]);
