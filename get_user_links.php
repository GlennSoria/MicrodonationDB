<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json');

include 'config.php';

$user_id = intval($_GET['user_id'] ?? 0);

if ($user_id <= 0) {
    echo json_encode([
        ['provider' => 'bank', 'status' => 'none'],
        ['provider' => 'gcash', 'status' => 'none']
    ]);
    exit;
}

// BANK
$bank_status = 'none';
$stmt = $conn->prepare(
    "SELECT status FROM linked_banks WHERE user_id = ? ORDER BY created_at DESC LIMIT 1"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($row = $res->fetch_assoc()) {
    $bank_status = $row['status'];
}
$stmt->close();

// GCASH
$gcash_status = 'none';
$stmt = $conn->prepare(
    "SELECT status FROM linked_gcash WHERE user_id = ? ORDER BY created_at DESC LIMIT 1"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($row = $res->fetch_assoc()) {
    $gcash_status = $row['status'];
}
$stmt->close();

echo json_encode([
    ['provider' => 'bank', 'status' => $bank_status],
    ['provider' => 'gcash', 'status' => $gcash_status]
]);
