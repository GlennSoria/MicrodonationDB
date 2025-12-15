<?php
include 'config.php';

$data = json_decode(file_get_contents('php://input'), true);

$title = $data['title'] ?? '';
$description = $data['description'] ?? '';
$target_amount = $data['target_amount'] ?? 0;

if (!$title) {
    echo json_encode(['success' => false, 'message' => 'Title required']);
    exit;
}

// current_amount starts at 0, status = 'active', created_at = now
$stmt = $conn->prepare(
    "INSERT INTO projects (title, description, target_amount, current_amount, status, created_at) 
     VALUES (?, ?, ?, 0, 'active', NOW())"
);
$stmt->bind_param("ssd", $title, $description, $target_amount);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Insert failed']);
}
?>
