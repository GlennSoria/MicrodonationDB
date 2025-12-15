<?php
header('Content-Type: application/json');
include 'config.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
  echo json_encode([
    'success' => false,
    'message' => 'Invalid JSON input'
  ]);
  exit;
}

if (!isset($data['email']) || !isset($data['password'])) {
  echo json_encode([
    'success' => false,
    'message' => 'Missing credentials'
  ]);
  exit;
}

$email = $data['email'];
$password = $data['password'];

$stmt = $conn->prepare(
  "SELECT id, name, email, password, wallet FROM users WHERE email=? LIMIT 1"
);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo json_encode([
    'success' => false,
    'message' => 'User not found'
  ]);
  exit;
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
  echo json_encode([
    'success' => false,
    'message' => 'Invalid password'
  ]);
  exit;
}

unset($user['password']);

echo json_encode([
  'success' => true,
  'user' => $user
]);
