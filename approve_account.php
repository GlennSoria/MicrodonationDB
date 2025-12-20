<?php
include 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? 0;
$status = $data['status'] ?? '';
$provider = $data['provider'] ?? '';

if (!$id || !$status || !$provider) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit;
}

$table = $provider === 'bank' ? 'linked_banks' : 'linked_gcash';

$stmt = $conn->prepare("UPDATE $table SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Update failed']);
}

$conn->close();
?>
