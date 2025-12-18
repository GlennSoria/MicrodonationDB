<?php
header('Content-Type: application/json');
include '../config.php';

$data = json_decode(file_get_contents("php://input"), true);

if (
  !isset($data['id']) ||
  !isset($data['title']) ||
  !isset($data['description']) ||
  !isset($data['target_amount']) ||
  !isset($data['status'])
) {
  echo json_encode(['success' => false, 'message' => 'Missing fields']);
  exit;
}

$stmt = $conn->prepare("
  UPDATE projects
  SET title = ?, description = ?, target_amount = ?, status = ?
  WHERE id = ?
");

$stmt->bind_param(
  "ssdsi",
  $data['title'],
  $data['description'],
  $data['target_amount'],
  $data['status'],
  $data['id']
);

echo json_encode(['success' => $stmt->execute()]);
