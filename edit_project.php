<?php
include 'config.php';

$data = json_decode(file_get_contents('php://input'), true);

$id = $data['id'] ?? 0;
$title = $data['title'] ?? '';
$description = $data['description'] ?? '';
$target_amount = $data['target_amount'] ?? 0;
$status = $data['status'] ?? 'active';

if (!$id || !$title) {
    echo json_encode(['success' => false]);
    exit;
}

$stmt = $conn->prepare(
    "UPDATE projects SET title=?, description=?, target_amount=?, status=? WHERE id=?"
);
$stmt->bind_param("ssdsi", $title, $description, $target_amount, $status, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Update failed']);
}
?>
