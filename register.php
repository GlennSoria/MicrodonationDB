<?php
include 'config.php';

$data = json_decode(file_get_contents("php://input"), true);

if (
  !isset($data['name']) ||
  !isset($data['email']) ||
  !isset($data['password'])
) {
  echo json_encode([
    'success' => false,
    'message' => 'Missing fields'
  ]);
  exit;
}

$name = $data['name'];
$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_DEFAULT);

// check duplicate email
$check = $conn->prepare("SELECT id FROM users WHERE email=?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
  echo json_encode([
    'success' => false,
    'message' => 'Email already exists'
  ]);
  exit;
}

$stmt = $conn->prepare(
  "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
);
$stmt->bind_param("sss", $name, $email, $password);

if ($stmt->execute()) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode([
    'success' => false,
    'error' => $stmt->error
  ]);
}
