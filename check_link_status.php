<?php
header('Content-Type: application/json');
include 'config.php';

$user_id = $_GET['user_id'] ?? null;
$provider = $_GET['provider'] ?? null;

if (!$user_id || !$provider) {
  echo json_encode(['linked' => false]);
  exit;
}

$stmt = $conn->prepare("
  SELECT id
  FROM linked_accounts
  WHERE user_id = ?
    AND provider = ?
    AND status = 'approved'
  LIMIT 1
");

$stmt->bind_param("is", $user_id, $provider);
$stmt->execute();

$result = $stmt->get_result();

echo json_encode([
  'linked' => $result->num_rows > 0
]);
