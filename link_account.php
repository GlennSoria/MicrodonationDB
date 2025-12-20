<?php
include 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

// Assign variables safely
$user_id = isset($data['user_id']) ? intval($data['user_id']) : 0;
$provider = isset($data['provider']) ? $data['provider'] : 'bank';
$account_name = isset($data['account_name']) ? $data['account_name'] : '';
$account_number = isset($data['account_number']) ? $data['account_number'] : '';
$bank_name = isset($data['bank_name']) ? $data['bank_name'] : ($provider === 'gcash' ? 'GCASH' : '');
$status = 'pending';

// Check required fields
if (!$user_id || !$account_number) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing User ID or Account Number'
    ]);
    exit;
}

// Check if user already has the same provider linked
$stmt_check = $conn->prepare("SELECT id, status FROM linked_accounts WHERE user_id=? AND provider=?");
$stmt_check->bind_param("is", $user_id, $provider);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows > 0) {
    $row = $result_check->fetch_assoc();
    echo json_encode([
        'success' => false,
        'message' => "You already have a {$provider} account linked (status: {$row['status']})."
    ]);
    exit;
}
$stmt_check->close();

// Insert linked account
$stmt = $conn->prepare(
    "INSERT INTO linked_accounts (user_id, provider, account_name, account_number, bank_name, status, created_at) 
     VALUES (?, ?, ?, ?, ?, ?, NOW())"
);
$stmt->bind_param("isssss", $user_id, $provider, $account_name, $account_number, $bank_name, $status);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => ucfirst($provider) . " account submitted for approval."
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
