<?php
include 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$account_id = isset($data['account_id']) ? intval($data['account_id']) : 0;
$provider = isset($data['provider']) ? $data['provider'] : '';
$action = isset($data['action']) ? $data['action'] : '';

if (!$account_id || !in_array($provider, ['bank', 'gcash']) || !in_array($action, ['approved', 'rejected'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

// Determine table based on provider
$table = $provider === 'bank' ? 'linked_banks' : 'linked_gcash';

// Use proper prepared statement with strings
if ($action === 'approved') {
    $stmt = $conn->prepare("UPDATE $table SET status = ?, approved_by = ?, approved_at = NOW() WHERE id = ?");
    $status = 'approved';
    $approved_by = 'admin';
} else { // rejected
    $stmt = $conn->prepare("UPDATE $table SET status = ?, approved_by = ?, approved_at = NOW() WHERE id = ?");
    $status = 'rejected';
    $approved_by = 'admin'; // NULL for rejected
}

// Bind parameters: string, string (or null), int
$stmt->bind_param("ssi", $status, $approved_by, $account_id);

if ($stmt->execute()) {
    $message = $action === 'approved' ? 'Account approved successfully' : 'Account rejected successfully';
    echo json_encode(['success' => true, 'message' => $message]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update account: '.$stmt->error]);
}

$stmt->close();
$conn->close();
?>
